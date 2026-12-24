<article class="post-card">

	<div class="post-header">
	
		<img class="post-avatar" src="<?= htmlspecialchars($postAvatar, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($postAuthor, ENT_QUOTES, 'UTF-8') ?>">
		
		<div>
			<h2 class="post-title"><?= htmlspecialchars($postTitle, ENT_QUOTES, 'UTF-8') ?></h2>
			<p class="post-metadata"><?= htmlspecialchars($postMetadata, ENT_QUOTES, 'UTF-8') ?></p>
		</div>
		
	</div>
	
	<div class="post-content">
	
		<p><?= htmlspecialchars($postContent, ENT_QUOTES, 'UTF-8') ?></p>
		
	</div>
	
	<div class="post-actions">
	
		<a href="<?= htmlspecialchars($postLink, ENT_QUOTES, 'UTF-8') ?>">Read More</a>
		
	</div>
	
</article>
