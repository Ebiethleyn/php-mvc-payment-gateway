<?php

class HomeController extends Controller
{
    // Method default yang otomatis dipanggil oleh core/App.php
    public function index()
    {
        // Kita siapkan data tiruan dulu sebelum pakai database nyata
        $data['judul'] = 'Katalog Produk - Cipta Karya';
        $data['produk'] = [
            'id' => 'PROD-001',
            'nama' => 'E-Book Panduan Eksklusif Investasi Saham & Crypto',
            'harga' => 150000,
            'deskripsi' => 'Belajar konsep fundamental analisis emiten perbankan, teknologi, dan manajemen aset digital dari nol.'
        ];

        // Lempar data ke halaman view index milik home
        $this->view('templates/header', $data);
        $this->view('home/index', $data);
        $this->view('templates/footer');
    }
}
