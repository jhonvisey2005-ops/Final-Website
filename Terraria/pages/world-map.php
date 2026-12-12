<?php
$pageTitle = 'World Map';
$current = 'World Map';
$assetPrefix = '../';

include '../includes/header.php';

$worldImg = wikiImages(['Biomes'])['Biomes'] ?? null;
?>

<main class="container-main">

    <h1 class="section-title mt-0">Explore the World Map</h1>

    <p class="small-note">
        A Terraria world is made of several vertical layers, each with different terrain, resources and challenges.
    </p>

    <?php if ($worldImg): ?>
        <img class="map-art" src="<?= htmlspecialchars($worldImg) ?>" alt="Terraria world layers" referrerpolicy="no-referrer">
    <?php endif; ?>

    <div class="two-col mt-4">

        <section class="paper-panel">
            <h3>Surface</h3>

            <p>
                The upper layer contains open skies, forests, deserts, snow and other surface biomes.
            </p>
        </section>

        <section class="paper-panel">
            <h3>Underground</h3>

            <p>
                Below the surface are cave systems, ores, treasure chests and hidden areas.
            </p>
        </section>

        <section class="paper-panel">
            <h3>Cavern</h3>

            <p>
                The deeper cavern layer contains valuable resources and tougher enemies.
            </p>
        </section>

        <section class="paper-panel">
            <h3>Underworld</h3>

            <p>
                The lowest region is a dangerous lava-filled area with important progression challenges.
            </p>
        </section>

    </div>

</main>

<?php include '../includes/footer.php'; ?>