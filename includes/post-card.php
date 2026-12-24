<article class="post-card">

	<div class="post-header">
	
		<img class="post-avatar" src="<?= $postAvatar ?>" alt="<? $postAuthor ?>">
		
		<div>
			<h2 class="post-title"><?= $postTitle ?></h2>
			<p class="post-metadata"><?= $postMetadata ?></p>
		</div>
		
	</div>
	
	<div class="post-content">
	
		<p><?= $postContent ?></p>
		
	</div>
	
	<div class="post-actions">
	
		<a href="<?= $postLink ?>">Read More</a>
		
	</div>
	
</article>
