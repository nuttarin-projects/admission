<?php

class DBManager
{
    private $conn;

    public function __construct()
    {
        // โหลดค่าจากไฟล์ .env ในโฟลเดอร์หลัก
        $envPath = __DIR__ . '/../../.env';
        if (file_exists($envPath)) {
            $env = parse_ini_file($envPath);
        } else {
            die("Error: ไม่พบไฟล์ .env กรุณาคัดลอกไฟล์ .env.example เป็น .env และตั้งค่าฐานข้อมูล");
        }

        $host     = $env['DB_HOST'] ?? 'db';
        $dbname   = $env['DB_NAME'] ?? 'admission';
        $username = $env['DB_USER'] ?? '';
        $password = $env['DB_PASS'] ?? '';

        try {
            $this->conn = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $username,
                $password
            );

            $this->conn->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $this->conn->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

        } catch (PDOException $e) {
            die("Database Error: " . $e->getMessage());
        }
    }

    public function getConnection()
    {
        return $this->conn;
    }
}

