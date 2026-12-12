<?php
$pageTitle = 'Home';
$current = 'Home';

include 'includes/header.php';
require 'data/content.php';
require_once 'includes/images.php';
?>

<main class="container-main">

    <section class="hero-panel">
        <div class="hero-copy">
            <h1>Welcome, Adventurer!</h1>

            <p>
                Explore the world of Terraria through this beginner-friendly encyclopedia.
                Discover useful items, mysterious biomes, helpful NPCs, powerful bosses and hidden facts.
            </p>

            <a class="pixel-btn" href="pages/terraria.php">Start Exploring</a>
            <a class="pixel-btn secondary" href="pages/about.php">About This Website</a>
        </div>
    </section>

    <h2 class="section-title">
        <span class="wood-heading">Explore the World</span>
    </h2>

    <div class="card-grid">

        <?php
        $quick = [
            ['Items & Weapons', 'Discover tools, gear and useful treasures.', 'pages/items.php', 'Terra Blade'],
            ['Bosses', 'Learn about major boss encounters.', 'pages/bosses.php', 'Moon Lord'],
            ['Biomes', 'Explore the different regions of the world.', 'pages/biomes.php', 'The Hallow'],
            ['NPCs', 'Meet the residents who can help you.', 'pages/npcs.php', 'Guide'],
            ['Crafting', 'Find out about crafting stations and materials.', 'pages/crafting.php', 'Anvil'],
            ['World Map', 'Understand the layers of a Terraria world.', 'pages/world-map.php', 'Caverns']
        ];

        // the last column is the wiki page title - fetch all 6 images with one API request
        $quickImages = wikiImages(array_column($quick, 3));

        foreach ($quick as $q):
        ?>

            <a class="game-card" href="<?= $q[2] ?>">
                <img src="<?= htmlspecialchars($quickImages[$q[3]] ?? imgPlaceholder($q[0])) ?>"
                     alt="<?= htmlspecialchars($q[0]) ?>"
                     loading="lazy"
                     referrerpolicy="no-referrer"
                     onerror="this.onerror=null;this.src=this.dataset.fallback;"
                     data-fallback="<?= htmlspecialchars(imgPlaceholder($q[0])) ?>">

                <div class="card-body">
                    <h3><?= $q[0] ?></h3>
                    <p><?= $q[1] ?></p>
                    <span class="fw-bold">Explore →</span>
                </div>
            </a>

        <?php endforeach; ?>

    </div>

    <div class="two-col mt-4">

        <section class="paper-panel">
            <h2>Fun Fact of the Day</h2>

            <p>
                <?= htmlspecialchars($facts[array_rand($facts)]) ?>
            </p>

            <a class="btn btn-success" href="pages/fun-facts.php">
                More Fun Facts
            </a>
        </section>

        <section class="paper-panel">
            <h2>About Terraria</h2>

            <p>
                Terraria is a 2D sandbox adventure game developed by Re-Logic.
                Dig underground, build a home, craft equipment and take on challenging enemies.
            </p>

            <a class="btn btn-success" href="pages/terraria.php">
                Learn About Terraria
            </a>
        </section>

    </div>

</main>

<?php include 'includes/footer.php'; ?>