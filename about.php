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
		$postAuthor = $siteName;
		$postTitle = "About Me";
		$postMetadata = "Get to know me a little!";
		$postContent = match ($theme) {
			"rsl" => <<<HTML
			<h2>Howdy!</h2>
			<p>I'm Logan, a raccoon on the internet who does stuff and people think that's cool :D</p>
			<p>I'm a furry based in San Antonio, and I dabble in music, art, coding... basically anything that involves the creation of something. I just can't help myself, y'know? I love to create. :3</p>
			<hr>
			<h2>How Did We Get Here?</h2>
			<p>I was (unfortunately) born in Enid, Oklahoma on January 1st, 2005. Yeah, I'm a new year's baby. I was told I got on the newspaper for it, but citation for that is needed since I was unable to find that myself when searching. Eh, what're ya gonna do. Anywho, I wasn't in Oklahoma for long, in fact I hardly remember it at all. I grew up in and around the San Antonio area in Texas, only moving occasionally here and there due to family drama.</p>
			<p>Growing up, I always really enjoyed making things, but I also preferred watching cartoons over live-action stuff. I was also diagnosed with Asperger's Syndrome when I was young, landing me on the autism spectrum. How does that correlate? Idk, but I wouldn't be surprised if it did; a lot of autistic people are obsessed with making stuff as much as I am.</p>
			<hr>
			<h2>What do I do?</h2>
			<p>I do a lot of things! It's a bit hard to list them all so I'll try my best, but bare with me.</p>
			<h3>Art</h3>
			<p>To be honest with y'all, I've been drawing ever since I was like, 7? It's hard to nail down exactly when I started since I never really dated my work until posting it online around 2016 or so. I'm pretty much self-taught, though I did take some art classes throughout elementary through high school.</p>
			<h3>Music</h3>
			<p>I've always been somewhat musically inclined. I loved going to music class in elementary school when we did rotational classes. I started taking music seriously when one of my substitute teachers (who ended up becoming my choir director freshman year of high school) complimented my voice. Ironically the next year, starting middle school, I joined band. That was my only year in band, I played the tuba.</p>
			<p>I couldn't feasibly stay in band, so remembering what I was told the year prior, I switched to choir the next year. Choir was basically my thing throughout the rest of school, with a few hiccups here and there due to one school I moved to not having a choir program.</p>
			<h3>Coding</h3>
			<p>I've always loved computers. It'd be hard to catch me not rambling on about Windows when I was like 10. When I was in 8th grade I took a class that taught me HTML coding, which was fun. Throughout and after high school, I found myself occasionally dabbling in game modding, whether that be Wii games, Friday Night Funkin, and whatever else that caught my eye. FNF really pushed me to learn more about coding specifically.</p>
			<h3>Storytelling</h3>
			<p>I would make comics in early middle school, and they'd always have some story or lore to them, even if they were just crappy Sonic the Hedgehog comics at first.<p>
			<p>Around 8th grade is when I started studying worldbuilding a bit more and made my own little "series" called "Heroes of the Dark Realm," which I ended up retiring in high school once I found out I was a furry and that story wasn't really going anywhere. Shortly before graduating high school though, I started REDRIFT, which is my current ongoing passion project which has been in development since I want to say 2022 or 2023. I'm very happy with REDRIFT so far and I'm excited to see what you all will think of it once it's finished. Tee hee :3</p>
			<hr>
			<h2>A Little More</h2>
			<p>Yatta yatta yatta I like stuff. </p>
			<hr>
			<p>Thank you for reading through this, I appreciate it!</p>
			HTML,
			"jsd" => <<<HTML
			<h2>Howdy!</h2>
			<p>I'm Jesper, a fatass dragon on the internet who does stuff and people think that's weird but cool :p</p>
			HTML,
			default => <<<HTML
			<h2>Howdy!</h2>
			<p>I'm Logan, a raccoon on the internet who does stuff and people think that's cool :D</p>
			<p>I have no idea what version of this website you're viewing, so... please send me a screenshot of this page and the (whatever it is) tab on the inspect page and shoot me a bug report!</p>
			HTML
		};
		$postLink = "#";
		$isFullPost = true;
		
		include 'includes/post-card.php';
		
		?>
		
	</section>
	
	<?php include 'includes/sidebar.php'; ?>
	
</main>

<?php include 'includes/footer.php'; ?>
