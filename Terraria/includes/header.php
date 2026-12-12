<?php

if (!isset($pageTitle)) {
    $pageTitle = 'Terraria Encyclopedia';
}

$navItems = [
    ['Home', 'index.php', '⌂'],
    ['Terraria', 'pages/terraria.php', '🌳'],
    ['Items', 'pages/items.php', '⚔'],
    ['Enchantments', 'pages/enchantments.php', '✦'],
    ['Biomes', 'pages/biomes.php', '🌲'],
    ['Bosses', 'pages/bosses.php', '☠'],
    ['NPCs', 'pages/npcs.php', '♟'],
    ['Crafting', 'pages/crafting.php', '⚒'],
    ['World Map', 'pages/world-map.php', '▧'],
    ['Fun Facts', 'pages/fun-facts.php', '★'],
    ['About', 'pages/about.php', 'ⓘ']
];

$current = $current ?? '';

require_once __DIR__ . '/images.php';
$banner = wikiImages(['Forest'])['Forest'] ?? null;

?>

<!DocType html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= htmlspecialchars($pageTitle) ?> | Terraria Encyclopedia</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="<?= $assetPrefix ?? '' ?>assets/css/style.css">

    <script>document.documentElement.classList.add('js');</script>

    <?php if ($banner): ?>
    <style>:root { --banner-img: url("<?= htmlspecialchars($banner, ENT_QUOTES) ?>"); }</style>
    <?php endif; ?>

</head>

<body>

    <header class="site-header">

        <div class="brand-banner">
            <div>

                <div class="brand-title">Terraria Encyclopedia</div>

                <div class="brand-subtitle">
                    Explore · Discover · Survive
                </div>

            </div>
        </div>

        <div class="nav-wrap">

            <nav class="nav-inner" aria-label="Main navigation">

                <?php foreach ($navItems as $nav): ?>

                    <a class="<?= $current === $nav[0] ? 'active' : '' ?>"
                       href="<?= $assetPrefix ?? '' ?><?= $nav[1] ?>">

                        <?= $nav[2] ?> <?= $nav[0] ?>

                    </a>

                <?php endforeach; ?>

            </nav>

        </div>

    </header>