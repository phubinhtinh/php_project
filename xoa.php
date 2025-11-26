<?php
    require_once 'pdo.php';

    $mysql = getPdo();
    if($mysql){
        $id = 60;
        $xoa = $mysql->prepare("DELETE FROM users WHERE id = :id");
        $xoa->bindParam(':id', $id, PDO:: PARAM_INT);
        $xoa->execute();
        echo "Xóa thành công";
    }
    else{
        echo "Kết nối thất bại";
    }


?>