<?php
require_once 'includes/bootstrap.php';

$pageTitle = "Home";

$keywords .= ", home, index";

include 'includes/header.php';
?>

<main>
    
    <section class="content">

        <?php
        
        $postAvatar = "assets/images/$theme/post-avatar.png";
        $postAuthor = "$siteName";
        $postTitle = "About Me";
        $postMetadata = "Get to know me a little!";
        $postContent = match ($theme) {
            "rsl" => "Howdy! I'm Logan, a raccoon on the internet who does stuff and people think that's cool :D",
            "jsd" => "Howdy! I'm Jesper, a fatass dragon on the internet who does stuff and people think that's weird but cool :p",
            default => "Howdy! I'm Logan, a raccoon on the internet who does stuff and people think that's cool :D",
        };
        $postLink = "about.php";
        $isFullPost = false;
        
        include 'includes/post-card.php';
        
        ?>

    </section>

    <?php include 'includes/sidebar.php'; ?>

</main>

<?php include 'includes/footer.php'; ?>
