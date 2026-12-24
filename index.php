<?php
require_once 'includes/bootstrap.php';

$pageTitle = "Home";

$keywords .= ", home, index";

$separator = " ~ ";

$sidebarMode = "contextual";

include 'includes/header.php';
?>

<main>
    
    <section class="content">

        <?php
        
        $postAvatar = "assets/images/$theme/post-avatar.png";
        $postAuthor = "RaccStarLogan";
        // TODO: change out RaccStarLogan with Jesper Skulldragon if theme is jsd instead of rsl
        $postTitle = "Post Title";
        $postMetadata = "Metadata or flavor text";
        $postContent = "Lorem ipsum dolor sit amet, consectetur adipiscing elit...";
        $postLink = "#";
        
        include 'includes/post-card.php';
        
        ?>

    </section>

    <!-- Sidebar content can grab from any page, like recent blog posts or portfolio entries. -->
    <!-- On specific pages, the sidebar can just show relevant content for that page. -->
    <!-- But on index or non-specific pages (like 404 or whatever), it'll pull from all pages. -->
    <!-- Just make sure it follows age gate policies once I implement that. -->

    <aside class="sidebar">
        
        <?php include 'includes/sidebar.php'; ?>

    </aside>

</main>

<?php include 'includes/footer.php'; ?>
