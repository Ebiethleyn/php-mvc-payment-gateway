<?php

class OrderController extends Controller
{
    public function checkout()
    {
        // 1. Pastikan data dikirim lewat metode POST
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $product_name = filter_var($_POST['product_name'], FILTER_SANITIZE_SPECIAL_CHARS);
            $price = (int)$_POST['price'];
            $order_id = 'INV-' . time(); // Generate ID unik berdasar timestamp

            // 2. Ambil Secret Key Xendit dari file .env
            $env = parse_ini_file(__DIR__ . '/../../.env');
            $secret_key = $env['XENDIT_SECRET_KEY'] ?? '';

            // 3. Siapkan payload/data untuk dikirim ke Xendit Invoice API
            $payload = [
                'external_id' => $order_id,
                'amount' => $price,
                'description' => 'Pembayaran untuk: ' . $product_name,
                'invoice_duration' => 86400, // Valid selama 24 jam
                // Halaman tujuan user setelah selesai bayar di Xendit
                'success_redirect_url' => 'http://localhost/CoreMVC-Xendit-Engine/order/status/' . $order_id
            ];

            // 4. Hit API Xendit menggunakan cURL Native
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'https://api.xendit.co/v2/invoices');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

            // Mengabaikan verifikasi SSL Certificate di lingkungan Localhost
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

            // Xendit menggunakan HTTP Basic Auth, password-nya dikosongkan (ServerKey + ':')
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Authorization: Basic ' . base64_encode($secret_key . ':')
            ]);

            $response = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            // 5. Decode respon dari Xendit
            $result = json_decode($response, true);

            // FIX: Xendit merespon dengan HTTP Code 200 saat sukses membuat invoice
            if ($http_code == 200 && isset($result['invoice_url'])) {
                $checkout_url = $result['invoice_url'];

                // 6. Simpan ke database via Model dengan status PENDING
                $this->model('OrderModel')->createOrder($order_id, $product_name, $price, $checkout_url);

                // 7. Lempar data ke halaman view checkout
                $data['judul'] = 'Ringkasan Checkout';
                $data['order'] = [
                    'order_id' => $order_id,
                    'product_name' => $product_name,
                    'price' => $price,
                    'checkout_url' => $checkout_url
                ];

                $this->view('templates/header', $data);
                $this->view('order/checkout', $data);
                $this->view('templates/footer');
            } else {
                // Jika terjadi kegagalan sistem yang sesungguhnya
                die("Xendit API Error: " . ($result['message'] ?? 'Koneksi gagal atau konfigurasi key salah.'));
            }
        } else {
            // Jika diakses langsung tanpa POST, balikkan ke home
            header('Location: http://localhost/CoreMVC-Xendit-Engine/');
            exit;
        }
    }

    // Fungsi untuk menampilkan status pembayaran terakhir setelah redirect dari Xendit
    public function status($order_id)
    {
        $data['judul'] = 'Status Pembayaran';
        $data['order'] = $this->model('OrderModel')->getOrderById($order_id);

        $this->view('templates/header', $data);
        $this->view('order/status', $data);
        $this->view('templates/footer');
    }
}
