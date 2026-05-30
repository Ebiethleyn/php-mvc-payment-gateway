<?php

class OrderModel
{
    private $db;

    public function __construct()
    {
        // Otomatis membuat koneksi database baru saat model dipanggil
        $this->db = new Database();
    }

    // Fungsi untuk menyimpan data transaksi awal dengan status PENDING
    public function createOrder($order_id, $product_name, $gross_amount, $checkout_url)
    {
        $query = "INSERT INTO orders (order_id, product_name, gross_amount, status, checkout_url) 
                  VALUES (:order_id, :product_name, :gross_amount, 'PENDING', :checkout_url)";

        $this->db->query($query);
        $this->db->bind(':order_id', $order_id);
        $this->db->bind(':product_name', $product_name);
        $this->db->bind(':gross_amount', $gross_amount);
        $this->db->bind(':checkout_url', $checkout_url);

        return $this->db->execute();
    }

    // Fungsi untuk mencari data order berdasarkan order_id (dipakai di halaman status)
    public function getOrderById($order_id)
    {
        $this->db->query("SELECT * FROM orders WHERE order_id = :order_id");
        $this->db->bind(':order_id', $order_id);
        return $this->db->single();
    }
}
