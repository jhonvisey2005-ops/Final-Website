<?php
$listingTitle = 'Items & Weapons';
$listingNav = 'Items';
$listingIntro = 'A collection of useful equipment, tools, materials and consumables.';
require __DIR__ . '/../data/content.php';
$listingData = $items;
include __DIR__ . '/../includes/listing-template.php';
?>
