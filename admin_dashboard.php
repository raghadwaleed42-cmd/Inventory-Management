<?php
require 'auth.php';
require 'db_connect.php';
require_login('admin');

$notice = '';

// إضافة منتج جديد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $unit = trim($_POST['unit']);
    $quantity = (int)$_POST['quantity'];
    $min_quantity = (int)$_POST['min_quantity'];
    $price = (float)$_POST['price'];
    $branch = trim($_POST['branch']);
    $status = $quantity <= 0 ? 'نفذ' : ($quantity <= $min_quantity ? 'منخفض' : 'متوفر');

    $sql = "INSERT INTO products (name, category, description, unit, quantity, min_quantity, price, branch, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssiidss", $name, $category, $description, $unit, $quantity, $min_quantity, $price, $branch, $status);

    if ($stmt->execute()) {
        $notice = "<div class='alert alert-success' role='alert'>تم إضافة المنتج بنجاح!</div>";
    } else {
        $notice = "<div class='alert alert-danger' role='alert'>فشل في إضافة المنتج: " . htmlspecialchars($conn->error) . "</div>";
    }
    $stmt->close();
}

// تسجيل حركة مخزون (إدخال / إخراج)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_transaction'])) {
    $product_id = (int)$_POST['product_id'];
    $type = $_POST['type'];
    $quantity = (int)$_POST['quantity'];
    $transaction_date = $_POST['transaction_date'];
    $branch = trim($_POST['branch']);
    $notes = trim($_POST['notes']);
    $employee_id = $_SESSION['user_id'];

    // التأكد من توفر الكمية الكافية عند الإخراج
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
            // تحديث كمية المنتج
            if ($type === 'إدخال') {
                $conn->query("UPDATE products SET quantity = quantity + $quantity WHERE id = $product_id");
            } else {
                $conn->query("UPDATE products SET quantity = quantity - $quantity WHERE id = $product_id");
            }
            // تحديث حالة المنتج تلقائيًا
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

// حذف منتج
if (isset($_GET['delete_product_id'])) {
    $delete_id = (int)$_GET['delete_product_id'];
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        $notice = "<div class='alert alert-success' role='alert'>تم حذف المنتج بنجاح!</div>";
    } else {
        $notice = "<div class='alert alert-danger' role='alert'>فشل في حذف المنتج!</div>";
    }
    $stmt->close();
}

// حذف موظف
if (isset($_GET['delete_employee_id'])) {
    $delete_id = (int)$_GET['delete_employee_id'];
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'employee'");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        $notice = "<div class='alert alert-success' role='alert'>تم حذف الموظف بنجاح!</div>";
    } else {
        $notice = "<div class='alert alert-danger' role='alert'>فشل في حذف الموظف!</div>";
    }
    $stmt->close();
}

// استرجاع البيانات لعرضها
$products_result = $conn->query("SELECT id, name, category, unit, quantity, min_quantity, price, branch, status FROM products ORDER BY id DESC");
$products_for_select = $conn->query("SELECT id, name, quantity FROM products ORDER BY name ASC");
$employees_result = $conn->query("SELECT id, name, email, branch, created_at FROM users WHERE role = 'employee' ORDER BY id DESC");

$transactions_sql = "SELECT t.id, p.name AS product_name, u.name AS employee_name, t.type, t.quantity, t.transaction_date, t.branch, t.notes
                      FROM inventory_transactions t
                      LEFT JOIN products p ON t.product_id = p.id
                      LEFT JOIN users u ON t.employee_id = u.id
                      ORDER BY t.transaction_date DESC, t.id DESC";
$transactions_result = $conn->query($transactions_sql);

// إحصائيات سريعة
$total_products = $conn->query("SELECT COUNT(*) AS c FROM products")->fetch_assoc()['c'];
$low_stock = $conn->query("SELECT COUNT(*) AS c FROM products WHERE status = 'منخفض'")->fetch_assoc()['c'];
$out_of_stock = $conn->query("SELECT COUNT(*) AS c FROM products WHERE status = 'نفذ'")->fetch_assoc()['c'];
$total_employees = $conn->query("SELECT COUNT(*) AS c FROM users WHERE role = 'employee'")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم مدير المخزن</title>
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
        .stat-card {
            border-radius: 10px;
            color: #fff;
            padding: 20px;
            margin-bottom: 20px;
        }
        .stat-card h3 { font-size: 28px; margin-bottom: 5px; }
        .bg-total { background-color: #3E6049; }
        .bg-low { background-color: #FFC107; color:#212529 !important; }
        .bg-out { background-color: #dc3545; }
        .bg-employees { background-color: #2196F3; }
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
        <a class="navbar-brand" href="admin_dashboard.php">نظام إدارة المخازن</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">الرئيسية</a></li>
            </ul>
            <span class="navbar-text text-white me-3">
                مرحبًا، <?php echo htmlspecialchars($_SESSION['user_name']); ?> (مدير مخزن)
            </span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">تسجيل الخروج</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h1 class="text-center mb-4">لوحة تحكم مدير المخزن</h1>

    <?php echo $notice; ?>

    <!-- بطاقات إحصائية سريعة -->
    <div class="row">
        <div class="col-md-3 col-6">
            <div class="stat-card bg-total">
                <h3><?php echo $total_products; ?></h3>
                <p class="mb-0">إجمالي الأصناف</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card bg-low">
                <h3><?php echo $low_stock; ?></h3>
                <p class="mb-0">أصناف منخفضة</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card bg-out">
                <h3><?php echo $out_of_stock; ?></h3>
                <p class="mb-0">أصناف نافذة</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card bg-employees">
                <h3><?php echo $total_employees; ?></h3>
                <p class="mb-0">عدد الموظفين</p>
            </div>
        </div>
    </div>

    <!-- التابات -->
    <ul class="nav nav-tabs mt-3" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="add-product-tab" data-bs-toggle="tab" data-bs-target="#add-product" type="button" role="tab">إضافة منتج</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="products-tab" data-bs-toggle="tab" data-bs-target="#products" type="button" role="tab">المنتجات الحالية</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="transaction-tab" data-bs-toggle="tab" data-bs-target="#transaction" type="button" role="tab">تسجيل حركة مخزون</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="log-tab" data-bs-toggle="tab" data-bs-target="#log" type="button" role="tab">سجل الحركات</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="employees-tab" data-bs-toggle="tab" data-bs-target="#employees" type="button" role="tab">إدارة الموظفين</button>
        </li>
    </ul>

    <div class="tab-content bg-white p-4 border border-top-0 rounded-bottom" id="myTabContent">

        <!-- إضافة منتج -->
        <div class="tab-pane fade show active" id="add-product" role="tabpanel">
            <h2 class="mb-4">إضافة منتج جديد</h2>
            <form method="POST" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">اسم المنتج</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">التصنيف</label>
                    <input type="text" name="category" class="form-control" placeholder="مثال: أجهزة إلكترونية">
                </div>
                <div class="col-md-12">
                    <label class="form-label">الوصف</label>
                    <textarea name="description" class="form-control" rows="2"></textarea>
                </div>
                <div class="col-md-3">
                    <label class="form-label">وحدة القياس</label>
                    <input type="text" name="unit" class="form-control" value="قطعة" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">الكمية الحالية</label>
                    <input type="number" name="quantity" class="form-control" min="0" value="0" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">الحد الأدنى للتنبيه</label>
                    <input type="number" name="min_quantity" class="form-control" min="0" value="10" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">السعر</label>
                    <input type="number" step="0.01" name="price" class="form-control" min="0" value="0">
                </div>
                <div class="col-md-6">
                    <label class="form-label">الفرع / المخزن</label>
                    <select name="branch" class="form-select" required>
                        <option value="المخزن الرئيسي">المخزن الرئيسي</option>
                        <option value="شمال غزة">شمال غزة</option>
                        <option value="جنوب غزة">جنوب غزة</option>
                        <option value="شرق غزة">شرق غزة</option>
                        <option value="غرب غزة">غرب غزة</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" name="add_product" class="btn btn-success w-100">إضافة المنتج</button>
                </div>
            </form>
        </div>

        <!-- عرض المنتجات -->
        <div class="tab-pane fade" id="products" role="tabpanel">
            <h2 class="mb-4">المنتجات الحالية</h2>
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="productsTable">
                    <thead>
                        <tr>
                            <th>الرقم</th>
                            <th>الاسم</th>
                            <th>التصنيف</th>
                            <th>الوحدة</th>
                            <th>الكمية</th>
                            <th>الحد الأدنى</th>
                            <th>السعر</th>
                            <th>الفرع</th>
                            <th>الحالة</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($products_result && $products_result->num_rows > 0) {
                            while ($row = $products_result->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['category']); ?></td>
                                <td><?php echo htmlspecialchars($row['unit']); ?></td>
                                <td><?php echo $row['quantity']; ?></td>
                                <td><?php echo $row['min_quantity']; ?></td>
                                <td><?php echo number_format($row['price'], 2); ?></td>
                                <td><?php echo htmlspecialchars($row['branch']); ?></td>
                                <td><span class="status-badge status-<?php echo $row['status']; ?>"><?php echo $row['status']; ?></span></td>
                                <td>
                                    <a href="?delete_product_id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من حذف هذا المنتج؟')">حذف</a>
                                </td>
                            </tr>
                        <?php }
                        } else { ?>
                            <tr><td colspan="10" class="text-center">لا توجد منتجات مسجلة بعد.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- تسجيل حركة مخزون -->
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
                        <option value="شمال غزة">شمال غزة</option>
                        <option value="جنوب غزة">جنوب غزة</option>
                        <option value="شرق غزة">شرق غزة</option>
                        <option value="غرب غزة">غرب غزة</option>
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

        <!-- سجل الحركات -->
        <div class="tab-pane fade" id="log" role="tabpanel">
            <h2 class="mb-4">سجل حركات المخزون</h2>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>الرقم</th>
                            <th>المنتج</th>
                            <th>الموظف</th>
                            <th>النوع</th>
                            <th>الكمية</th>
                            <th>التاريخ</th>
                            <th>الفرع</th>
                            <th>ملاحظات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($transactions_result && $transactions_result->num_rows > 0) {
                            while ($row = $transactions_result->fetch_assoc()) {
                                $badge = $row['type'] === 'إدخال' ? 'bg-success' : 'bg-danger'; ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['product_name'] ?? 'منتج محذوف'); ?></td>
                                <td><?php echo htmlspecialchars($row['employee_name'] ?? '-'); ?></td>
                                <td><span class="badge <?php echo $badge; ?>"><?php echo $row['type']; ?></span></td>
                                <td><?php echo $row['quantity']; ?></td>
                                <td><?php echo $row['transaction_date']; ?></td>
                                <td><?php echo htmlspecialchars($row['branch']); ?></td>
                                <td><?php echo htmlspecialchars($row['notes']); ?></td>
                            </tr>
                        <?php }
                        } else { ?>
                            <tr><td colspan="8" class="text-center">لا توجد حركات مسجلة بعد.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- إدارة الموظفين -->
        <div class="tab-pane fade" id="employees" role="tabpanel">
            <h2 class="mb-4">الموظفون الحاليون</h2>
            <p>لإضافة موظف جديد يمكنه إنشاء حساب من صفحة <a href="register.php">تسجيل</a> واختيار الدور "موظف مخزن".</p>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>الرقم</th>
                            <th>الاسم</th>
                            <th>البريد الإلكتروني</th>
                            <th>الفرع</th>
                            <th>تاريخ الانضمام</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($employees_result && $employees_result->num_rows > 0) {
                            while ($row = $employees_result->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($row['branch']); ?></td>
                                <td><?php echo $row['created_at']; ?></td>
                                <td>
                                    <a href="?delete_employee_id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من حذف هذا الموظف؟')">حذف</a>
                                </td>
                            </tr>
                        <?php }
                        } else { ?>
                            <tr><td colspan="6" class="text-center">لا يوجد موظفون مسجلون بعد.</td></tr>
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
$conn->close();
?>
