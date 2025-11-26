<?php

    require_once 'truyVan.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bảng 6 Hàng, 2 Cột</title>
    <style>
        /* Đặt CSS này vào giữa thẻ <style> */

        body {
            height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6; 
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
        }

        .table-container {
            width: 60%;
            max-width: 600px; /* Bảng 2 cột nên để chiều rộng vừa phải */
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); 
        }

        h2 {
            text-align: center;
            color: #007bff; /* Màu xanh dương */
        }

        .styled-table {
            width: 100%;
            border-collapse: collapse; 
            font-size: 1em;
            border-radius: 8px;
            overflow: hidden; 
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            margin-top:-150px;
        }

        /* Định dạng Tiêu đề Bảng */
        .styled-table thead tr {
            background-color: #007bff; /* Màu xanh dương chủ đạo */
            color: #ffffff;
            text-align: center;
            font-weight: 600;
        }

        /* Định dạng các ô Tiêu đề và Dữ liệu */
        .styled-table th,
        .styled-table td {
            padding: 12px 15px;
        }

        /* Định dạng các Hàng dữ liệu (Row) */
        .styled-table tbody tr {
            border-bottom: 1px solid #e0e0e0; /* Đường kẻ mờ dưới mỗi hàng */
        }
        .styled-table thead th{
            border-right: 1px solid #e0e0e0;
        }
        .styled-table tbody td{
            text-align: center;
            border-right: 1px solid #e0e0e0;
        }

        /* Hiệu ứng xen kẽ màu nền cho các hàng */
        .styled-table tbody tr:nth-of-type(odd) {
            background-color: #f9f9f9; /* Màu trắng cho hàng lẻ */
        }

        /* Màu nền nhẹ nhàng hơn cho hàng chẵn */
        .styled-table tbody tr:nth-of-type(even) {
            background-color: #e9f5ff; /* Màu xanh dương rất nhạt cho hàng chẵn */
        }

        /* Dòng cuối cùng không có đường viền dưới */
        .styled-table tbody tr:last-of-type {
            border-bottom: 2px solid #007bff;
        }

        /* Hiệu ứng khi di chuột qua hàng */
        .styled-table tbody tr:hover {
            background-color: #d8edff; 
            font-weight: 500;
            color: #0056b3;
            cursor: pointer;
        }
        .button-items{
            margin:auto;
            margin-top:20px;
            width: 70%;
            display: flex;
            justify-content: space-between;
        }
        .button-items a{
            text-decoration: none;
            color: #696969;
        }
        .button-items button{
            width: 120px;
            height: 30px;
            background-color: #00ffff;
            border: none;
            border-radius: 10px;
            /* color: white; */
        }
    </style>
</head>
<body>

    <div class="table-container">
        <h2>📋 Thông tin Cấu hình</h2>
        <table class="styled-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>EMAIL</th>
                    <th>PASSWORD</th>
                    <th>ROLE</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach ($du_lieu as $hang) {
                        echo "<tr>";
                        // Cần truy cập vào từng phần tử bằng tên cột:
                        echo "<td>" . htmlspecialchars($hang['id'])    . "</td>"."&nbsp;&nbsp;";
                        echo "<td>" . htmlspecialchars($hang['email']) . "</td>". "&nbsp;&nbsp;";
                        echo "<td>" . htmlspecialchars($hang['password']) . "</td>". "&nbsp;&nbsp;";
                        echo "<td>" . htmlspecialchars($hang['role']) . "</td>". "&nbsp;&nbsp;";
                        echo "</tr>";
                        echo "<br>";
                }
                ?>
            </tbody>
        </table>
       <div class="button-items">
            <button>
                <a href="http://localhost/php/login-them.php">Thêm Dữ liệu</a>
            </button>
            <button>
                <a href="#">Xóa Dữ liệu</a>
            </button>
            <button>
                <a href="#">Sửa Dữ liệu</a>
            </button>
       </div>
        
    </div>

</body>
</html>
