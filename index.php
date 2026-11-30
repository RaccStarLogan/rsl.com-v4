<?php

    $pageTitle = "Home";

    $theme = "rsl";

    $pageDescription = "The official website/blog for RaccStarLogan. Here you can find music, art, and other stuff. Keep an eye out for my passion project: REDRIFT!";

    $keywords = "RaccStarLogan, Raccoon, Rockstar, Logan, NotHereBoi, music, portfolio, art, furry, blog, personal, website, REDRIFT, furry funkers";

    $sidebarMode = "global";

    $bannerImage = "assets/images/" . $theme . "/default-banner.png";

?>

<!-- TODO: seperate header, metadata (bootstrap?) and footer into their own files.-->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> ~ RaccStarLogan</title>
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

        <main>
            
            <section class="content">

                <article class="post-card">

                    <div class="post-header">

                        <img class="post-avatar" src="assets/images/<?= $theme ?>/post-avatar.png" alt="RaccStarLogan">

                        <div>

                            <h2 class="post-title">Post Title</h2>
                            <p class="post-metadata">Metadata or flavor text</p>

                        </div>

                    </div>

                    <div class="post-content">

                        <p> Lorem ipsum dolor sit amet, consectetur adipiscing elit...</p>

                    </div>

                    <div class="post-actions">

                        <a href="#">Read More</a>

                    </div>

                </article>

            </section>

            <!-- Sidebar content can grab from any page, like recent blog posts or portfolio entries. -->
            <!-- On specific pages, the sidebar can just show relevant content for that page. -->
            <!-- But on index or non-specific pages (like 404 or whatever), it'll pull from all pages. -->
            <!-- Just make sure it follows age gate policies once I implement that. -->

            <aside class="sidebar">
                
                <section class="sidebar-widget">

                    <h3>Recent Updates</h3>

                    <ul>
                        <li>
                            <p>Website V4 Development</p>
                            <ul>
                                <li>Built from the ground up in PHP!</li>
                            </ul>
                        </li>
                        <li>
                            <p>REDRIFT Development</p>
                            <ul>
                                <li>Still looking for voice actors!</li>
                            </ul>
                        </li>
                    </ul>

                </section>

                <section class="sidebar-widget">

                    <h3>Recent Music</h3>

                    <ul>
                        <li>
                            <p>CH34T_C0D35</p>
                            <ul>
                                <li>Little vent I did building off of...</li>
                            </ul>
                        </li>
                        <li>
                            <p>Judas' Theme</p>
                            <ul>
                                <li>In the depths of the abandoned...</li>
                            </ul>
                        </li>
                    </ul>
                </section>

            </aside>

        </main>

        <footer>
            <!-- Footer is also a horizontal list, but should be centered too. -->
            <a href="index.php"><img src="assets/images/<?= $theme ?>/headerlogo.svg" alt="RaccStarLogan" style="height:60px;"></a>
            <ul>
                <li>&copy; 2019-<?= date("Y") ?> RaccStarLogan</li>
                <li>All Rights Reserved</li>
                <li><a href="mailto:contact@raccstarlogan.com">Contact Me</a></li>
                <li><a href="placeholder">18+ Page</a></li>
            </ul>
        </footer>

    </div>

</body>

</html>