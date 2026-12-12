<?php
$listingTitle = 'Enchantments & Modifiers';
$listingNav = 'Enchantments';
$listingIntro = 'Learn how modifiers can change weapon and accessory statistics.';
require __DIR__ . '/../data/content.php';
$listingData = $enchantments;
include __DIR__ . '/../includes/listing-template.php';
?>
