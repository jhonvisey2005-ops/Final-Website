<?php
$pageTitle = 'Fun Facts';
$current = 'Fun Facts';
$assetPrefix = '../';

include '../includes/header.php';
require '../data/content.php';
?>

<main class="container-main">

    <h1 class="section-title mt-0">Terraria Fun Facts</h1>

    <p class="small-note">
        A few interesting details about the game and its world.
    </p>

    <div class="card-grid">

        <?php foreach ($facts as $i => $fact): ?>

            <article class="game-card">

                <div class="card-body">

                    <span class="tag">Fact <?= $i + 1 ?></span>

                    <h3 class="mt-2">Did you know?</h3>

                    <p><?= htmlspecialchars($fact) ?></p>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

</main>

<?php include '../includes/footer.php'; ?>