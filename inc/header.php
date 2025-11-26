<?php
require_once __DIR__ . "/config.php";

if (!isset($page_title)) { $page_title = ""; }
if (!isset($page_description)) { $page_description = ""; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars(seo_title($page_title)); ?></title>

    <!-- Meta tags for SEO -->
    <meta name="description" content="<?= htmlspecialchars(seo_description($page_description)); ?>">
    <meta name="keywords" content="economic management, economic policy, economic research, professional institute, IEMS Nigeria, economic leadership, economic development, Nigeria, economic training, economic certifications, policy management">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Open Graph -->
    <meta property="og:title" content="<?= htmlspecialchars(seo_title($page_title)); ?>">
    <meta property="og:description" content="<?= htmlspecialchars(seo_description($page_description)); ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="IEMS-Nigeria">

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="assests/css/style.css">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <div class="logo">
    <!-- Image logo -->
    <div class="logo-icon">
        <img src="assests/img/logo.png" alt="IEMS-Nigeria Logo">
    </div>
    <div class="logo-text">
        <span class="logo-title">IEMS-Nigeria</span>
        <span class="logo-subtitle">Institute of Economic Management and Sciences of Nigeria</span>
    </div>
</div>

        <nav class="main-nav" id="mainNav">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="programmes.php">Programmes</a></li>
                <li><a href="membership.php">Membership</a></li>
                <li><a href="conference.php">Conference 2026</a></li>
                <li><a href="awards.php">Awards</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
        <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>
<main>
