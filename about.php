<?php
require_once 'includes/bootstrap.php';

$pageTitle = "About Me";
$keywords .= ", about, biography";

include 'includes/header.php';
?>

<main>

	<section class="content">
	
		<?php
		
		$postAvatar = "assets/images/$theme/post-avatar.png";
		$postAuthor = "RaccStarLogan";
		// TODO: change out RaccStarLogan with Jesper Skulldragon if theme is jsd instead of rsl
		$postTitle = "About Me";
		$postMetadata = "Get to know me a little!";
		$postContent = "Howdy! I'm a raccoon on the internet who does stuff and people think that's cool :3";
		$postLink = "#";
		
		include 'includes/post-card.php';
		
		?>
		
	</section>
	
	<?php include 'includes/sidebar.php'; ?>
	
</main>

<?php include 'includes/footer.php'; ?>
