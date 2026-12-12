<?php
$listingTitle = 'Bosses';
$listingNav = 'Bosses';
$listingIntro = 'Meet some of the major challenges found throughout the game.';
require __DIR__ . '/../data/content.php';
$listingData = $bosses;
include __DIR__ . '/../includes/listing-template.php';
?>
