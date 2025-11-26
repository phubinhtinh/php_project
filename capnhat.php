
<?php

    require_once 'pdo.php';

    $mysql = getPdo();
    if($mysql){
        $id = 1;
        $password=  "phuhihi";
        $capNhat = $mysql->prepare("UPDATE users SET password = :password WHERE id = :id");
        $capNhat->bindParam(":password", $password);
        $capNhat->bindParam(":id", $id);
        $capNhat->execute();  
        echo "Thực thi thành công!";
    }
    else{
        echo "Kết nối thất bại";
    }
?>