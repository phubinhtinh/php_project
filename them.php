

<?php
    require_once 'pdo.php';
    if(isset($_POST['id']) && isset($_POST['email']) && isset($_POST['password'])&& isset($_POST['role'])){
        $id = $_POST['id'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $role = $_POST['role'];
    }
    $mysql = getPdo();
    if($mysql){
        $ten_bang = 'users';;
        $stms = $mysql->prepare("INSERT INTO $ten_bang(id, email, password, role) VALUES(:id, :email, :password, :role)");
        $stms->bindParam(':id', $id);
        $stms->bindParam(':email', $email);
        $stms->bindParam(':password', $password);
        $stms->bindParam(':role', $role);
        $stms->execute();
        echo "Thực thi thành công";
    }
    else{
        echo "Kết nội thất bại";
    }
?>