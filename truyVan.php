<?php
    require_once 'pdo.php';

    $mysql = getPdo();
    if($mysql){
        $ten_bang = 'users';
        $stmt = $mysql->prepare("SELECT * FROM $ten_bang ORDER BY id ASC");
        $stmt->execute();
        $du_lieu = $stmt->fetchAll();
    }
    else{
        echo "Kết nối thất bại";
    }

?>