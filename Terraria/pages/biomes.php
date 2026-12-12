<?php
$listingTitle = 'Biomes';
$listingNav = 'Biomes';
$listingIntro = 'Explore the environments, regions and unique world areas.';
require __DIR__ . '/../data/content.php';
$listingData = $biomes;
include __DIR__ . '/../includes/listing-template.php';
?>
