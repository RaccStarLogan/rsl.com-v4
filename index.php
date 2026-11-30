<?php
require_once 'includes/bootstrap.php';

$pageTitle = "Home";

$keywords .= ", home, index";

$sidebarMode = "global";

$separator = " ~ ";

include 'includes/header.php';
?>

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

<?php include 'includes/footer.php'; ?>