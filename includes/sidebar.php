<aside class="sidebar">

<?php
	/*
	Sidebar content can grab from any page, like recent blog posts or portfolio entries.
	On specific pages, the sidebar can just show relevant content for that page.
	But on index or non-specific pages (like 404 or whatever), it'll pull from all pages.
	Just make sure it follows age gate policies once I implement that.
	*/
?>

<?php if ($sidebarMode === "global"): ?>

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

<?php elseif ($sidebarMode === "contextual"): ?>

<section class="sidebar-widget">

	<h3>Recent/Relevant Posts</h3>
	
	<?php
	//	TODO: make the title dynamic based on if it's a pageType=post or not.
	/*
		TODO: make this display recent posts from the current page type,
		which will be set by another flag.
		PHP flag will be: $pageType = blog, portfolio, post
		
		$pageType blog: show recent blog posts. Kind of like FurAffinity journals,
		following the format $postTitle on top and $postMetadata on the bottom,
		linking to $postLink. Has an avatar.
		
		$pageType portfolio: show recent portfolio entries, categorized based on the
		type of portfolio entry, formatted the same as blog but will have thumbnails
		instead of an avatar.
		
		$pageType post: show other posts relevant to the post, set by a flag $relevantPosts,
		following the same format as the other page types. These are formatted as a list.
	*/
	?>
	
	<ul>
		<li>
			<a class="post-title" href="#">Placeholder</a>
			<p class="post-metadata">Placeholder</p>
		</li>
	</ul>

</section>

<?php elseif ($sidebarMode === "custom"): ?>

<section class="sidebar-widget">

	<!-- do whatever -->
	
	<!-- in hindsight we should probably make sidebar widgets their own include -->
	
</section>

<?php endif; ?>

</aside>
