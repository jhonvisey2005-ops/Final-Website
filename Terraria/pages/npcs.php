<?php
$listingTitle = 'NPCs and Characters';
$listingNav = 'NPCs';
$listingIntro = 'Get to know the town residents and the services they provide.';
require __DIR__ . '/../data/content.php';
$listingData = $npcs;
include __DIR__ . '/../includes/listing-template.php';
?>
