<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?><?= $separator ?>RaccStarLogan</title>
    <!-- TODO: change out RaccStarLogan with Jesper Skulldragon if theme is jsd instead of rsl -->
    <link rel="stylesheet" href="assets/css/layout.css">
    <link rel="stylesheet" href="assets/css/colors/<?= $theme ?>.css">
    <!-- TODO: if theme is anything but what's defined, default to rsl -->
    <link rel="icon" href="assets/images/<?= $theme ?>/favicon.ico" type="image/x-icon">
    <link rel="icon" href="assets/images/<?= $theme ?>/favicon.svg" type="image/svg+xml">
    <meta name="description" content="<?= $pageDescription ?>">
    <meta name="keywords" content="<?= $keywords ?>">
    <meta name="author" content="Logan Foster">
    <meta name="robots" content="index, follow">
    <style>
    :root {
        --footer-separator: "<?= $separator ?>";
    }
    </style>
</head>

<body>
    
<div class="page-container">
        
<header>
    <div class="header-content">
        <a href="index.php" class="logo"><img src="assets/images/<?= $theme ?>/headerlogo.svg" alt="RaccStarLogan"></a>
        <nav>                
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="commissions.php">Commissions</a></li>
                <li><a href="blog.php">Blog</a></li>
                <li><a href="portfolio.php">Portfolio</a></li>
            </ul>
        </nav>
    </div>
</header>

<section class="banner">
    <img src="<?= $bannerImage ?>" alt="Banner">
</section>
