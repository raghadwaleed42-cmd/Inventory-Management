<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة المخازن</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="نظام متكامل لإدارة المخازن والمخزون" />
    <meta name="author" content="" />
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <!-- إضافة رابط الخط Tajawal من Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        @font-face {
            font-family: 'Tajawal-Bold';
            src: url('font/Tajawal/Tajawal-Bold.ttf');
        }
        body {
            font-family: 'Tajawal-Bold'; /* استخدام الخط Tajawal */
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
            font-family: 'Tajawal-Bold'; /* استخدام الخط Tajawal */
        }
        .feature-icon {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background-color: #3E6049;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 15px;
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

    <div class="container">
        <div class="row mb-5 mt-5">
            <div class="col-6">
                <h4>من نحن</h4>
                <p>
                    نحن نظام متكامل لإدارة المخازن يهدف إلى تسهيل عمليات تتبع المخزون
                    وإدارة حركات الإدخال والإخراج بين الفروع بدقة وشفافية عالية.
                </p>
                <h4>رؤيتنا</h4>
                <p>
                    أن نكون الحل الرائد في مجال إدارة المخازن الرقمية، من خلال توفير
                    أدوات ذكية تضمن دقة الأرصدة وسرعة اتخاذ القرار.
                </p>
                <h4>رسالتنا</h4>
                <p>
                    نسعى لتوفير نظام موحّد يتيح لمديري وموظفي المخازن متابعة الكميات
                    لحظيًا، والحد من الفقد والهدر، والاعتماد على بيانات دقيقة لتحديد الأولويات.
                </p>
            </div>
            <div class="col-6">
                <img class="img-fluid" src="./img/volunteer-checking-food-donations-charity_23-2149230495 (1).jpg" alt="إدارة المخازن">
            </div>
        </div>

        <div class="row mt-5 ">
            <div class="row bg-light py-5">
                <div class="col-6">
                    <h4>أهداف النظام</h4>
                    <ul>
                        <li>تتبع كميات المخزون لحظيًا وبدقة.</li>
                        <li>تسجيل حركات الإدخال والإخراج لكل صنف.</li>
                        <li>تنبيه المسؤولين عند انخفاض المخزون أو نفاذه.</li>
                        <li>دعم إدارة عدة فروع/مخازن من مكان واحد.</li>
                    </ul>
                </div>
                <div class="col-6">
                    <h4>مميزات النظام</h4>
                    <p>
                        يوفر النظام لوحة تحكم خاصة بمدير المخزن لإضافة الأصناف وإدارة الموظفين
                        ومراقبة كل الحركات، ولوحة تحكم أخرى لموظف المخزن لتسجيل عمليات الإدخال
                        والإخراج ومتابعة الأرصدة الحالية بسهولة.
                    </p>
                    <p>
                        كما يعتمد النظام تصنيفًا واضحًا لحالة كل صنف (متوفر / منخفض / نفذ)
                        لتسهيل المتابعة واتخاذ القرار في الوقت المناسب.
                    </p>
                </div>
            </div>

            <div class="row mb-5 mt-5">
                <div class="col-6">
                    <img class="img-fluid" src="./img/world-humanitarian-day-concept-illustration_114360-6458.jpg" alt="كفاءة إدارة المخزون">
                </div>

                <div class="col-6">
                    <h4>أثر النظام في تحسين الكفاءة</h4>
                    <p>
                        يساهم النظام في تحسين كفاءة العمليات اللوجستية بشكل كبير، من خلال
                        توفير رؤية واضحة ودقيقة لحالة المخزون في كل فرع، مما يقلل من الأخطاء
                        اليدوية ويسرّع عمليات الجرد والتوريد.
                    </p>
                    <p>
                        بتوثيق كل حركة إدخال وإخراج، يمنح النظام الإدارة القدرة على تحليل
                        الاستهلاك، والتخطيط لعمليات الشراء المستقبلية بناءً على بيانات حقيقية،
                        بدلاً من التقديرات التقريبية.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- سكريبتات جافاسكريبت -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            console.log("الصفحة جاهزة!");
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
