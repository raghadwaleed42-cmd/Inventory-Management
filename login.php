<?php
session_start();
require 'db_connect.php';

$error_message = '';
$success_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            // تسجيل الدخول بنجاح
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['branch'] = $row['branch'];

            if ($row['role'] == 'admin') {
                header("Location: admin_dashboard.php");
                exit();
            } elseif ($row['role'] == 'employee') {
                header("Location: employee_dashboard.php");
                exit();
            }
        } else {
            $error_message = "كلمة المرور غير صحيحة!";
        }
    } else {
        $error_message = "البريد الإلكتروني غير موجود!";
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - نظام إدارة المخازن</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        @font-face {
            font-family: 'Tajawal-Bold';
            src: url('font/Tajawal/Tajawal-Bold.ttf');
        }
        body {
            font-family: 'Tajawal-Bold';
            direction: rtl;
            text-align: right;
            font-size: 15px;
        }
        .hero {
            background: url('aid-bg.jpg') no-repeat center center/cover;
            color: white;
            padding: 100px 0;
            text-align: center;
        }
        .navbar, footer {
            background-color: #3E6049;
        }
        footer {
            position: fixed;
            bottom: 10;
            width: 100%;
            background-color: #3E6049;
        }
    </style>
</head>

<body>
    <!-- شريط التنقل -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">نظام إدارة المخازن</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">الرئيسية</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.php">تسجيل الدخول</a></li>
                    <li class="nav-item"><a class="nav-link" href="register.php">تسجيل</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">اتصل بنا</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        <h1 class="text-center my-5">تسجيل الدخول</h1>

        <?php if (!empty($success_message)) { ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
        <?php } ?>
        <?php if (!empty($error_message)) { ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
        <?php } ?>

        <div class="row">
            <div class="col-7">
                <form action="" method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label">البريد الإلكتروني</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">كلمة المرور</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary">تسجيل الدخول</button>
                </form>
                <p class="text-muted mt-3">
                    للتجربة: مدير مخزن (admin@warehouse.com / Admin@123) — موظف مخزن (employee@warehouse.com / Employee@123)
                </p>
            </div>
            <div class="col-5">
                <img class="img-fluid" src="./img/5124556.jpg" alt="تسجيل الدخول">
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            <?php if (!empty($success_message)) { ?>
                setTimeout(function() {
                    document.querySelector(".alert-success").style.display = "none";
                }, 5000);
            <?php } ?>
        });
    </script>

    <footer class=" text-white text-center py-4">
        <div class="container">
            <p>&copy; 2025 جميع الحقوق محفوظة - نظام إدارة المخازن</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script src="js/datatables-simple-demo.js"></script>
</body>
</html>
