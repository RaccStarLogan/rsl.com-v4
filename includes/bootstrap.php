<?php

    $pageTitle = "";

    $theme = "rsl";
    
    $siteName = match ($theme) {
        "rsl" => "RaccStarLogan",
        "jsd" => "Jesper Skulldragon",
        default => "RaccStarLogan",
    };

    $pageDescription = "The official website/blog for RaccStarLogan. Here you can find music, art, and other stuff. Keep an eye out for my passion project: REDRIFT!";

    $keywords = "RaccStarLogan, Raccoon, Rockstar, Logan, NotHereBoi, music, portfolio, art, furry, blog, personal, website, REDRIFT, LGBT, LGBTQIA+";
    
    if ($theme === "jsd") {
        $keywords .=", JesperSkulldragon, Jesper, skulldragon, skull, dragon, nsfw, fat, fatfur, adipophilia"
    }

    $sidebarMode = "global";

    $bannerImage = "assets/images/" . $theme . "/default-banner.png";

    $separator = " ~ ";

?>
