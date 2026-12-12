<?php
$listingTitle = 'Crafting & Materials';
$listingNav = 'Crafting';
$listingIntro = 'Discover crafting stations and the role they play in progression.';
require __DIR__ . '/../data/content.php';
$listingData = $crafting;
include __DIR__ . '/../includes/listing-template.php';
?>
