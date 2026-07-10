<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($metaDescription ?? 'HistoMedic - Sistema Integral de Gestión Hospitalaria'); ?>">
    <title><?php echo htmlspecialchars($title ?? 'HistoMedic'); ?></title>
    
    <!-- Google Fonts: Poppins (Porto Medical Theme font) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome for medical and tech icons -->
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> -->
    <link rel="stylesheet" href="public/font-awesome/css/all.min.css">

    <!-- Custom Style Sheet -->
    <link rel="stylesheet" href="public/css/style.css?v=<?php echo file_exists(__DIR__ . '/../../public/css/style.css') ? filemtime(__DIR__ . '/../../public/css/style.css') : time(); ?>">
</head>
<body class="loading-active">
    <!-- HistoMedic Preloader -->
    <div id="preloader" class="preloader">
        <div class="preloader-content">
            <div class="preloader-logo-container">
                <img src="public/images/logo.svg" alt="HistoMedic Logo" class="preloader-logo">
            </div>
            <div class="preloader-pulse">
                <svg class="ecg-svg" viewBox="0 0 100 30">
                    <path class="ecg-path" d="M0,15 L20,15 L25,5 L30,25 L35,10 L40,15 L60,15 L65,5 L70,25 L75,10 L80,15 L100,15" fill="none" stroke="var(--color-primary)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>
            <span class="preloader-text">Cargando...</span>
        </div>
    </div>

    <!-- Top Bar / Emergency / Quick Contact (Porto Medical Style) -->
    <div class="top-bar">
        <div class="container top-bar-content">
            <span class="top-info"><i class="fa-solid fa-location-dot"></i> Pachuca de Soto, Hidalgo.</span>
            <span class="top-info"><i class="fa-brands fa-whatsapp"></i> <a href="tel:+527714145162">+52 771 414 5162</a></span>
            <span class="top-info"><i class="fa-regular fa-envelope"></i> <a href="mailto:contacto@histomedic.mx">contacto@histomedic.mx</a></span>
            <span class="top-badge"><i class="fa-solid fa-shield-halved"></i> NOM-012-SSA3-2012</span>
        </div>
    </div>

    <!-- Header / Navigation -->
    <header class="main-header">
        <div class="container header-container">
            <!-- Logo -->
            <a href="index.php?route=home" class="logo-area">
                <img src="public/images/logo.svg" alt="HistoMedic Logo" class="logo-img">
            </a>

            <!-- Mobile Toggle -->
            <button class="nav-toggle" id="navToggle" aria-label="Abrir menú">
                <i class="fa-solid fa-bars"></i>
            </button>

            <!-- Navigation Links -->
            <?php $currentRoute = $_GET['route'] ?? 'home'; ?>
            <nav class="nav-menu" id="navMenu">
                <ul>
                    <li><a href="index.php?route=home" class="<?php echo ($currentRoute === 'home') ? 'active' : ''; ?>">Inicio</a></li>
                    <!-- <li><a href="index.php?route=plataforma" class="<?php echo ($currentRoute === 'plataforma') ? 'active' : ''; ?>">Plataforma</a></li> -->
                    <li><a href="index.php?route=modulos" class="<?php echo ($currentRoute === 'modulos') ? 'active' : ''; ?>">Módulos</a></li>
                    <li><a href="index.php?route=normatividad" class="<?php echo ($currentRoute === 'normatividad') ? 'active' : ''; ?>">Normatividad</a></li>
                    <li><a href="index.php?route=planes" class="<?php echo ($currentRoute === 'planes') ? 'active' : ''; ?>">Planes</a></li>
                    <li><a href="index.php?route=contacto" class="<?php echo ($currentRoute === 'contacto') ? 'active' : ''; ?>">Contacto</a></li>
                </ul>
            </nav>

            <!-- Header Action Buttons -->
            <div class="header-ctas">
                <a href="index.php?route=contacto" class="btn btn-outline">Agendar Demostración</a>
                <a href="index.php?route=contacto" class="btn btn-primary">Precios</a>
            </div>
        </div>
    </header>
