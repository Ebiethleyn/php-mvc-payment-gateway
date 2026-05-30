<?php

class WebhookController extends Controller
{

    public function receive()
    {
        // 1. Ambil data JSON mentah yang dikirim oleh Xendit
        $rawRequest = file_get_contents('php://input');
        $request = json_decode($rawRequest, true);

        // Logika pengaman: pastikan data yang masuk tidak kosong
        if (!$request) {
            http_response_code(400);
            echo "Payload tidak valid";
            exit;
        }

        // 2. Ambil data penting dari Xendit: ID Invoice (external_id) dan Status terbaru
        $order_id = $request['external_id'];
        $status = $request['status']; // Nilainya bisa 'PAID', 'SETTLED', atau 'EXPIRED'

        // 3. Jika status dari Xendit adalah PAID atau SETTLED, update database kita
        if ($status === 'PAID' || $status === 'SETTLED') {

            // Kita panggil OrderModel untuk memperbarui status pesanan
            $db = new Database();
            $query = "UPDATE orders SET status = 'SUCCESS' WHERE order_id = :order_id";
            $db->query($query);
            $db->bind(':order_id', $order_id);
            $db->execute();

            // Beri respon ke Xendit bahwa kita sukses menerima data
            http_response_code(200);
            echo "Database berhasil diperbarui menjadi SUCCESS";
        } else {
            http_response_code(200);
            echo "Status bukan pembayaran sukses, tidak ada perubahan database";
        }
    }
}
