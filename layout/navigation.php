<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>القلعة - الجودة ليست خياراً أساس</title>

    <!-- Bootstrap RTL CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.rtl.min.css" rel="stylesheet">

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/8.4.5/swiper-bundle.min.css">

    <!-- Google Fonts - Cairo & Amiri Quran -->
    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;500;600;700;800;900&family=Amiri+Quran&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- style -->
    <link rel="stylesheet" href="css/style.css">
<link rel="icon" href="assets/images/Logo.svg" type="image/svg+xml">

</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container navbar-container">
            <a class="navbar-brand" href="#">
                <img src="assets/images/Logo.svg" alt="Logo">
            </a>

            <!-- Desktop Navigation -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav m-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">من نحن</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="services.php">خدماتنا</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="projects.php">مشاريعنا</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">تواصل معنا</a>
                    </li>
                </ul>
            </div>

            <!-- Desktop Right Side -->
            <div class="left-nav">
                <button class="btn lang-btn">EN</button>
                <a href="#contact" class="conatct-btn">تواصل معنا</a>
            </div>

            <!-- Mobile Toggle Button -->
            <div class="mobile-toggle" id="mobileToggle">
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Mobile Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Mobile Sidebar -->
    <div class="mobile-sidebar" id="mobileSidebar">
        <div class="sidebar-header">
            <img src="assets/images/Logo.svg" alt="Logo">
            <div class="sidebar-tagline">الجودة ليست خياراً أساس</div>
        </div>

        <nav class="sidebar-nav">
            <a href="index.php" class="sidebar-nav-item">الرئيسية</a>
            <a href="about.php" class="sidebar-nav-item">من نحن</a>
            <a href="services.php" class="sidebar-nav-item">خدماتنا</a>
            <a href="projects.php" class="sidebar-nav-item">مشاريعنا</a>
            <a href="contact.php" class="sidebar-nav-item">تواصل معنا</a>
        </nav>

        <div class="sidebar-footer">
            <a href="#contact" class="sidebar-contact-btn">تواصل معنا</a>
            <button class="sidebar-lang-btn">English</button>
        </div>
    </div>