<?php
    session_start();

    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
        exit();
    }

    $email = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: "Segoe UI", Tahoma, sans-serif;
        }

        body {
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
        }

        .dashboard-card {
            width: 400px;
            background: #fff;
            padding: 40px;
            border-radius: 14px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
            text-align: center;
            color: #333;
        }

        .dashboard-card h1 {
            margin-bottom: 20px;
        }

        .logout-btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102,126,234,0.3);
        }

        .logout-btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102,126,234,0.4);
        }
    </style>
</head>
<body>

    <div class="dashboard-card">
        <h1>Xin chào, <?php echo htmlspecialchars($email); ?>!</h1>
        <p>Chào mừng bạn đến với dashboard.</p>
        <a href="logout.php"><button class="logout-btn">Đăng xuất</button></a>
    </div>

</body>
</html>
