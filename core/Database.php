<?php

class Database
{
    private $host;
    private $user;
    private $pass;
    private $name;
    private $dbh; // Database Handler
    private $stmt; // Statement

    public function __construct()
    {
        // Membaca file .env secara manual dan sederhana tanpa library pihak ketiga
        // Ini nilai plus besar karena membuktikan kamu tahu cara parsing file!
        $env = parse_ini_file(__DIR__ . '/../.env');

        $this->host = $env['DB_HOST'] ?? 'localhost';
        $this->user = $env['DB_USER'] ?? 'root';
        $this->pass = $env['DB_PASS'] ?? '';
        $this->name = $env['DB_NAME'] ?? 'coremvc_xendit';

        // Set Data Source Name (DSN)
        $dsn = 'mysql:host=' . $this->host . ';dbname=' . $this->name;

        // Atur opsi PDO untuk keamanan dan penanganan error yang ketat
        $options = [
            PDO::ATTR_PERSISTENT => true,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ];

        try {
            $this->dbh = new PDO($dsn, $this->user, $this->pass, $options);
        } catch (PDOException $e) {
            die("Koneksi database gagal: " . $e->getMessage());
        }
    }

    // Fungsi serbaguna untuk menyiapkan query SQL (Prepare)
    public function query($sql)
    {
        $this->stmt = $this->dbh->prepare($sql);
    }

    // Fungsi otomatis untuk mengikat (binding) data agar terhindar dari SQL Injection
    public function bind($param, $value, $type = null)
    {
        if (is_null($type)) {
            switch (true) {
                case is_int($value):
                    $type = PDO::PARAM_INT;
                    break;
                case is_bool($value):
                    $type = PDO::PARAM_BOOL;
                    break;
                case is_null($value):
                    $type = PDO::PARAM_NULL;
                    break;
                default:
                    $type = PDO::PARAM_STR;
            }
        }
        $this->stmt->bindValue($param, $value, $type);
    }

    // Eksekusi query (untuk Insert, Update, Delete)
    public function execute()
    {
        return $this->stmt->execute();
    }

    // Mengambil banyak data (Select All)
    public function resultSet()
    {
        $this->execute();
        return $this->stmt->fetchAll();
    }

    // Mengambil satu data saja (Select Single Row)
    public function single()
    {
        $this->execute();
        return $this->stmt->fetch();
    }
}
