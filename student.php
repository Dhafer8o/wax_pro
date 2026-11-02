<?php
$pageTitle = 'بيانات المتدرب';
include 'includes/header.php';
?>

<!-- ===========================
     PAGE HEADER
=========================== -->
<section class="page-header">
    <div class="page-header-content container">
        <h1>بيانات <span>المتدرب</span></h1>
        <p style="color:rgba(255,255,255,0.55);margin-bottom:15px;">
            معلومات المتدرب المسؤول عن تطوير هذا الموقع
        </p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">الرئيسية</a></li>
                <li class="breadcrumb-item active" aria-current="page">بيانات المتدرب</li>
            </ol>
        </nav>
    </div>
</section>

<!-- ===========================
     STUDENT SECTION
=========================== -->
<section class="student-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-10 fade-up">

                <!-- Student Card -->
                <div class="student-card">

                    <!-- Card Header -->
                    <div class="student-card-header">
                        <img src="images/logo.png" alt="Wax Pro Logo" class="student-header-logo"
                             onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                        <div class="student-avatar" style="display:none;">ع</div>
                        <h2>علي ابراهيم الحسين</h2>
                        <div class="college-badge">
                            <i class="bi bi-building me-1"></i>
                            الكلية التقنية
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="student-card-body">

                        <!-- Name -->
                        <div class="student-info-row">
                            <div class="student-info-icon">
                                <i class="bi bi-person-fill"></i>
                            </div>
                            <div>
                                <div class="student-info-label">الاسم الكامل</div>
                                <div class="student-info-value">علي ابراهيم الحسين</div>
                            </div>
                        </div>

                        <!-- Academic Number -->
                        <div class="student-info-row">
                            <div class="student-info-icon">
                                <i class="bi bi-hash"></i>
                            </div>
                            <div>
                                <div class="student-info-label">الرقم الأكاديمي</div>
                                <div class="student-info-value number-ltr">443157775</div>
                            </div>
                        </div>

                        <!-- Section Number -->
                        <div class="student-info-row">
                            <div class="student-info-icon">
                                <i class="bi bi-diagram-3-fill"></i>
                            </div>
                            <div>
                                <div class="student-info-label">رقم الشعبة</div>
                                <div class="student-info-value number-ltr">66688</div>
                            </div>
                        </div>

                        <!-- Course -->
                        <div class="student-info-row">
                            <div class="student-info-icon">
                                <i class="bi bi-laptop-fill"></i>
                            </div>
                            <div>
                                <div class="student-info-label">المادة الدراسية</div>
                                <div class="student-info-value">تقنيات الأنترنت المتقدمة</div>
                            </div>
                        </div>

                        <!-- College -->
                        <div class="student-info-row">
                            <div class="student-info-icon">
                                <i class="bi bi-mortarboard-fill"></i>
                            </div>
                            <div>
                                <div class="student-info-label">الكلية</div>
                                <div class="student-info-value">الكلية التقنية</div>
                            </div>
                        </div>

                        <!-- Project -->
                        <div class="student-info-row">
                            <div class="student-info-icon">
                                <i class="bi bi-code-slash"></i>
                            </div>
                            <div>
                                <div class="student-info-label">مشروع التدريب</div>
                                <div class="student-info-value">
                                    مغسلة واكس برو للسيارات المتنقلة
                                    <span class="badge ms-2"
                                          style="background:var(--primary);font-size:0.72rem;border-radius:20px;padding:3px 10px;font-family:'Tajawal',sans-serif;">
                                        موقع ويب
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Project Logo -->
                        <div class="student-info-row">
                            <div class="student-info-icon">
                                <i class="bi bi-image-fill"></i>
                            </div>
                            <div>
                                <div class="student-info-label">شعار المشروع</div>
                                <div class="mt-2">
                                    <img src="images/logo.png" alt="Wax Pro Logo"
                                         style="max-width:140px;height:auto;border-radius:10px;
                                                background:#f8f8f8;padding:10px;border:1px solid rgba(0,0,0,0.06);"
                                         onerror="this.style.display='none';this.nextElementSibling.style.display='inline-block';">
                                    <span style="display:none;color:var(--gray);font-size:0.85rem;font-style:italic;">
                                        ضع ملف الشعار في <code>images/logo.png</code>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Technologies -->
                        <div class="student-info-row" style="border-bottom:none;">
                            <div class="student-info-icon">
                                <i class="bi bi-tools"></i>
                            </div>
                            <div>
                                <div class="student-info-label">التقنيات المستخدمة</div>
                                <div class="mt-2 d-flex flex-wrap gap-2">
                                    <?php
                                    $techs = [
                                        ['icon'=>'bi-filetype-html', 'name'=>'HTML5',       'color'=>'#e34f26'],
                                        ['icon'=>'bi-filetype-css',  'name'=>'CSS3',        'color'=>'#264de4'],
                                        ['icon'=>'bi-bootstrap',     'name'=>'Bootstrap 5', 'color'=>'#7952b3'],
                                        ['icon'=>'bi-filetype-js',   'name'=>'JavaScript',  'color'=>'#f0db4f'],
                                        ['icon'=>'bi-filetype-php',  'name'=>'PHP',         'color'=>'#777bb4'],
                                    ];
                                    foreach ($techs as $tech) {
                                        echo "<span style='background:rgba(0,0,0,0.05);border:1px solid rgba(0,0,0,0.1);
                                                   color:var(--dark);padding:5px 12px;border-radius:20px;
                                                   font-size:0.82rem;font-weight:600;display:flex;align-items:center;gap:6px;'>
                                                <i class='bi {$tech['icon']}' style='color:{$tech['color']};'></i>
                                                {$tech['name']}
                                              </span>";
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>

                    </div><!-- end card body -->

                    <!-- Card Footer -->
                    <div class="student-card-footer">
                        <p>
                            <i class="bi bi-calendar3 me-1"></i>
                            <?php echo date('Y'); ?> — الكلية التقنية
                        </p>
                        <span class="semester-badge">
                            <i class="bi bi-award-fill me-1"></i>
                            مشروع نهائي
                        </span>
                    </div>

                </div><!-- end student-card -->

                <!-- Back button -->
                <div class="text-center mt-4">
                    <a href="index.php" class="btn btn-primary-custom px-5 py-2">
                        <i class="bi bi-house-door-fill me-2"></i>
                        العودة للصفحة الرئيسية
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
