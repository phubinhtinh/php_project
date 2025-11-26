<?php
     function getPdo(){
          $host = 'localhost:3307'; // Hoặc địa chỉ IP/hostname của máy chủ MySQL
          $db   = 'qlbh';
          $user = 'root';
          $pass = '123456';
          $charset = 'utf8mb4';

          $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
          $options = [
          PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Báo lỗi dưới dạng ngoại lệ
          PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,     // Mặc định trả về mảng kết hợp
          PDO::ATTR_EMULATE_PREPARES   => false,                // Tắt giả lập prepared statements để bảo mật hơn
          ];

          try {
               $pdo = new PDO($dsn, $user, $pass, $options);

          } catch (\PDOException $e) {
               // Hiển thị thông báo lỗi nếu kết nối thất bại
               throw new \PDOException($e->getMessage(), (int)$e->getCode());
          }
          return $pdo;
     }
?>