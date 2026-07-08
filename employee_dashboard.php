<?php
require 'auth.php';
require 'db_connect.php';
require_login('employee');

$notice = '';
$employee_id = $_SESSION['user_id'];

// تسجيل حركة مخزون (إدخال / إخراج)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_transaction'])) {
    $product_id = (int)$_POST['product_id'];
    $type = $_POST['type'];
    $quantity = (int)$_POST['quantity'];
    $transaction_date = $_POST['transaction_date'];
    $branch = trim($_POST['branch']);
    $notes = trim($_POST['notes']);

    $ok = true;
    if ($type === 'إخراج') {
        $check = $conn->prepare("SELECT quantity FROM products WHERE id = ?");
        $check->bind_param("i", $product_id);
        $check->execute();
        $res = $check->get_result()->fetch_assoc();
        $check->close();
        if (!$res || $res['quantity'] < $quantity) {
            $ok = false;
            $notice = "<div class='alert alert-danger' role='alert'>الكمية المطلوب إخراجها أكبر من الكمية المتوفرة في المخزون!</div>";
        }
    }

    if ($ok) {
        $stmt = $conn->prepare("INSERT INTO inventory_transactions (product_id, employee_id, type, quantity, transaction_date, branch, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iisisss", $product_id, $employee_id, $type, $quantity, $transaction_date, $branch, $notes);

        if ($stmt->execute()) {
            if ($type === 'إدخال') {
                $conn->query("UPDATE products SET quantity = quantity + $quantity WHERE id = $product_id");
            } else {
                $conn->query("UPDATE products SET quantity = quantity - $quantity WHERE id = $product_id");
            }
            $conn->query("UPDATE products SET status = CASE
                            WHEN quantity <= 0 THEN 'نفذ'
                            WHEN quantity <= min_quantity THEN 'منخفض'
                            ELSE 'متوفر' END
                          WHERE id = $product_id");

            $notice = "<div class='alert alert-success' role='alert'>تم تسجيل الحركة بنجاح!</div>";
        } else {
            $notice = "<div class='alert alert-danger' role='alert'>فشل في تسجيل الحركة: " . htmlspecialchars($conn->error) . "</div>";
        }
        $stmt->close();
    }
}

// استرجاع المخزون الحالي
$products_result = $conn->query("SELECT id, name, category, unit, quantity, branch, status FROM products ORDER BY name ASC");
$products_for_select = $conn->query("SELECT id, name, quantity FROM products ORDER BY name ASC");

// سجل حركات الموظف نفسه
$my_transactions_sql = "SELECT t.id, p.name AS product_name, t.type, t.quantity, t.transaction_date, t.branch, t.notes
                         FROM inventory_transactions t
                         LEFT JOIN products p ON t.product_id = p.id
                         WHERE t.employee_id = ?
                         ORDER BY t.transaction_date DESC, t.id DESC";
$stmt_my = $conn->prepare($my_transactions_sql);
$stmt_my->bind_param("i", $employee_id);
$stmt_my->execute();
$my_transactions_result = $stmt_my->get_result();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم موظف المخزن</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
            background-color: #f4f6f5;
        }
        .navbar, footer {
            background-color: #3E6049;
        }
        .nav-tabs .nav-link.active {
            background-color: #3E6049;
            color: #fff;
        }
        .nav-tabs .nav-link {
            color: #3E6049;
            font-weight: 600;
        }
        .status-badge { padding: 5px 10px; border-radius: 5px; color: #fff; font-size: 13px; }
        .status-متوفر { background-color: #198754; }
        .status-منخفض { background-color: #FFC107; color:#212529; }
        .status-نفذ { background-color: #dc3545; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="employee_dashboard.php">نظام إدارة المخازن</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">الرئيسية</a></li>
            </ul>
            <span class="navbar-text text-white me-3">
                مرحبًا، <?php echo htmlspecialchars($_SESSION['user_name']); ?> (موظف مخزن - <?php echo htmlspecialchars($_SESSION['branch']); ?>)
            </span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">تسجيل الخروج</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h1 class="text-center mb-4">لوحة تحكم موظف المخزن</h1>

    <?php echo $notice; ?>

    <ul class="nav nav-tabs mt-3" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="stock-tab" data-bs-toggle="tab" data-bs-target="#stock" type="button" role="tab">المخزون الحالي</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="transaction-tab" data-bs-toggle="tab" data-bs-target="#transaction" type="button" role="tab">تسجيل حركة مخزون</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="mylog-tab" data-bs-toggle="tab" data-bs-target="#mylog" type="button" role="tab">سجل حركاتي</button>
        </li>
    </ul>

    <div class="tab-content bg-white p-4 border border-top-0 rounded-bottom" id="myTabContent">

        <!-- المخزون الحالي -->
        <div class="tab-pane fade show active" id="stock" role="tabpanel">
            <h2 class="mb-4">المخزون الحالي</h2>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>اسم المنتج</th>
                            <th>التصنيف</th>
                            <th>الوحدة</th>
                            <th>الكمية</th>
                            <th>الفرع</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($products_result && $products_result->num_rows > 0) {
                            while ($row = $products_result->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['category']); ?></td>
                                <td><?php echo htmlspecialchars($row['unit']); ?></td>
                                <td><?php echo $row['quantity']; ?></td>
                                <td><?php echo htmlspecialchars($row['branch']); ?></td>
                                <td><span class="status-badge status-<?php echo $row['status']; ?>"><?php echo $row['status']; ?></span></td>
                            </tr>
                        <?php }
                        } else { ?>
                            <tr><td colspan="6" class="text-center">لا توجد منتجات مسجلة بعد.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- تسجيل حركة -->
        <div class="tab-pane fade" id="transaction" role="tabpanel">
            <h2 class="mb-4">تسجيل حركة مخزون (إدخال / إخراج)</h2>
            <form method="POST" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">اختيار المنتج</label>
                    <select name="product_id" class="form-select" required>
                        <option value="">اختر المنتج</option>
                        <?php if ($products_for_select && $products_for_select->num_rows > 0) {
                            while ($row = $products_for_select->fetch_assoc()) { ?>
                            <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['name']); ?> (المتوفر حاليًا: <?php echo $row['quantity']; ?>)</option>
                        <?php } } ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">نوع الحركة</label>
                    <select name="type" class="form-select" required>
                        <option value="إدخال">إدخال (توريد)</option>
                        <option value="إخراج">إخراج (صرف)</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">الكمية</label>
                    <input type="number" name="quantity" class="form-control" min="1" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">تاريخ الحركة</label>
                    <input type="date" name="transaction_date" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">الفرع / المخزن</label>
                    <select name="branch" class="form-select" required>
                        <option value="المخزن الرئيسي">المخزن الرئيسي</option>
                        <option value="شمال غزة" <?php echo ($_SESSION['branch'] === 'شمال غزة') ? 'selected' : ''; ?>>شمال غزة</option>
                        <option value="جنوب غزة" <?php echo ($_SESSION['branch'] === 'جنوب غزة') ? 'selected' : ''; ?>>جنوب غزة</option>
                        <option value="شرق غزة" <?php echo ($_SESSION['branch'] === 'شرق غزة') ? 'selected' : ''; ?>>شرق غزة</option>
                        <option value="غرب غزة" <?php echo ($_SESSION['branch'] === 'غرب غزة') ? 'selected' : ''; ?>>غرب غزة</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">ملاحظات</label>
                    <input type="text" name="notes" class="form-control">
                </div>
                <div class="col-12">
                    <button type="submit" name="add_transaction" class="btn btn-success w-100">تسجيل الحركة</button>
                </div>
            </form>
        </div>

        <!-- سجل حركاتي -->
        <div class="tab-pane fade" id="mylog" role="tabpanel">
            <h2 class="mb-4">سجل حركاتي</h2>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>المنتج</th>
                            <th>النوع</th>
                            <th>الكمية</th>
                            <th>التاريخ</th>
                            <th>الفرع</th>
                            <th>ملاحظات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($my_transactions_result && $my_transactions_result->num_rows > 0) {
                            while ($row = $my_transactions_result->fetch_assoc()) {
                                $badge = $row['type'] === 'إدخال' ? 'bg-success' : 'bg-danger'; ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['product_name'] ?? 'منتج محذوف'); ?></td>
                                <td><span class="badge <?php echo $badge; ?>"><?php echo $row['type']; ?></span></td>
                                <td><?php echo $row['quantity']; ?></td>
                                <td><?php echo $row['transaction_date']; ?></td>
                                <td><?php echo htmlspecialchars($row['branch']); ?></td>
                                <td><?php echo htmlspecialchars($row['notes']); ?></td>
                            </tr>
                        <?php }
                        } else { ?>
                            <tr><td colspan="6" class="text-center">لم تقم بتسجيل أي حركات بعد.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<footer class="text-white text-center py-4 mt-5">
    <div class="container">
        <p>&copy; 2025 جميع الحقوق محفوظة - نظام إدارة المخازن</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="js/scripts.js"></script>
</body>
</html>
<?php
$stmt_my->close();
$conn->close();
?>
