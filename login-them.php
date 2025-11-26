<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Đăng Nhập Đẹp</title>
    <style>
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f0f2f5; /* Màu nền nhẹ nhàng */
        display: flex;
        flex-direction:column;
        justify-content: center; /* Căn giữa ngang (Flexbox) */
        align-items: center; /* Căn giữa dọc (Flexbox) */
        min-height: 100vh; /* Đảm bảo đủ chiều cao để căn giữa dọc */
        margin: 0;
    }

    .login-container {
        width: 100%;
        max-width: 400px; /* Giới hạn chiều rộng form */
        padding: 30px;
    }

    .login-form {
        background: #ffffff;
        padding: 30px;
        border-radius: 12px;
        /* Hiệu ứng đổ bóng nổi bật */
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); 
    }

    h2 {
        text-align: center;
        color: #333;
        margin-bottom: 25px;
        font-weight: 600;
        border-bottom: 2px solid #007bff; /* Đường kẻ dưới tiêu đề */
        padding-bottom: 10px;
    }

    .input-group {
        margin-bottom: 20px;
    }

    .input-group label {
        display: block;
        margin-bottom: 8px;
        color: #555;
        font-weight: 500;
    }

    .input-group input,
    .input-group select {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
        box-sizing: border-box; /* Tính padding vào chiều rộng */
        transition: border-color 0.3s;
    }

    .input-group input:focus,
    .input-group select:focus {
        border-color: #007bff; /* Đổi màu viền khi focus */
        outline: none;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
    }

    .login-button {
        width: 100%;
        padding: 12px;
        background-color: #007bff; /* Màu nền nút */
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
        transition: background-color 0.3s;
    }

    .login-button:hover {
        background-color: #0056b3; /* Màu tối hơn khi di chuột */
    }
    </style>
</head>
<body>
    <h1>
        Thêm Sản Phẩm
    </h1>
    <div class="login-container">
        <form action="them.php" method="POST" class="login-form">
            <h2>Đăng Nhập Hệ Thống</h2>
            
            <div class="input-group">
                <label for="id">ID Người Dùng:</label>
                <input type="text" id="id" name="id" placeholder="Nhập ID..." required>
            </div>
            
            <div class="input-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="Nhập Email..." required>
            </div>
            
            <div class="input-group">
                <label for="password">Mật khẩu:</label>
                <input type="password" id="password" name="password" placeholder="Nhập Mật khẩu..." required>
            </div>
            
            <div class="input-group">
                <label for="role">Vai trò (Role):</label>
                <select id="role" name="role" required>
                    <option value="" disabled selected>Chọn vai trò của bạn</option>
                    <option value="admin">Admin</option>
                    <option value="customer">Customer</option>
                    <option value="guest">Guest</option>
                </select>
            </div>

            <button type="submit" class="login-button">Đăng Nhập</button>
        </form>
    </div>

</body>
</html>