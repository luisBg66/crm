<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'CRM' ?> — CatCode CRM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Syne:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>

<nav class="sidebar">
    <div class="sidebar-brand">
        <span class="brand-icon">◈</span>
        <span class="brand-name">CRM<em>test</em></span>
    </div>
    <ul class="sidebar-nav">
        <li><a href="/dashboard.php" class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>">
            <span class="nav-icon">▦</span> Dashboard
        </a></li>
        <li><a href="/clients.php" class="<?= $currentPage === 'clients' ? 'active' : '' ?>">
            <span class="nav-icon">◉</span> Clientes
        </a></li>
        <li><a href="/contacts.php" class="<?= $currentPage === 'contacts' ? 'active' : '' ?>">
            <span class="nav-icon">◈</span> Contactos
        </a></li>
    </ul>
    <div class="sidebar-footer">
        <span class="env-badge">ENTORNO PRUEBAS</span>
    </div>
</nav>

<main class="main-content">
    <div class="topbar">
        <h1 class="page-title"><?= $pageTitle ?? '' ?></h1>
        <div class="topbar-right">
            <span class="server-info">ubuntu · php/<?= PHP_MAJOR_VERSION.'.'.PHP_MINOR_VERSION ?></span>
        </div>
    </div>
    <div class="content-area">
