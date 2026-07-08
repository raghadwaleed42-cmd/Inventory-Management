<?php
require 'db_connect.php';

$error_message = '';
$success_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $branch = $_POST['branch'];

    $sql_check_email = "SELECT id FROM users WHERE email = ?";
    $stmt_check = $conn->prepare($sql_check_email);
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $result = $stmt_check->get_result();

    if ($result->num_rows > 0) {
        $error_message = "البريد الإلكتروني هذا موجود بالفعل! يرجى استخدام بريد إلكتروني آخر.";
    } else {
        $sql = "INSERT INTO users (name, email, password, role, branch) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $name, $email, $password, $role, $branch);

        if ($stmt->execute()) {
            $success_message = "تم تسجيلك بنجاح! يمكنك الآن تسجيل الدخول.";
        } else {
            $error_message = "حدث خطأ أثناء التسجيل، يرجى المحاولة مرة أخرى.";
        }
        $stmt->close();
    }
    $stmt_check->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل حساب جديد - نظام إدارة المخازن</title>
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
        <h1 class="text-center my-5">تسجيل مستخدم جديد</h1>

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
                        <label for="name" class="form-label">اسمك</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">البريد الإلكتروني</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">كلمة المرور</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label">الدور الوظيفي</label>
                        <select class="form-control" id="role" name="role" required>
                            <option value="admin">مدير مخزن</option>
                            <option value="employee">موظف مخزن</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="branch" class="form-label">الفرع / المخزن</label>
                        <select class="form-control" id="branch" name="branch" required>
                            <option value="المخزن الرئيسي">المخزن الرئيسي</option>
                            <option value="شمال غزة">شمال غزة</option>
                            <option value="جنوب غزة">جنوب غزة</option>
                            <option value="شرق غزة">شرق غزة</option>
                            <option value="غرب غزة">غرب غزة</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">تسجيل</button>
                </form>
            </div>
            <div class="col-5">
                <img class="img-fluid" src="./img/5124556.jpg" alt="تسجيل مستخدم جديد">
            </div>
        </div>
    </div>

    <footer class=" text-white text-center py-4">
        <div class="container">
            <p>&copy; 2025 جميع الحقوق محفوظة - نظام إدارة المخازن</p>
        </div>
    </footer>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            <?php if (!empty($success_message)) { ?>
                setTimeout(function() {
                    document.querySelector(".alert-success").style.display = "none";
                }, 5000);
            <?php } ?>
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script src="js/datatables-simple-demo.js"></script>
</body>
</html>
