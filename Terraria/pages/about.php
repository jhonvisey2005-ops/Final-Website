<?php
$pageTitle = 'About';
$current = 'About';
$assetPrefix = '../';

include '../includes/header.php';
?>

<main class="container-main">

    <section class="hero-panel">
        <div class="hero-copy">
            <h1>About Terraria Encyclopedia</h1>

            <p>
                A fan-made learning resource designed to make exploring Terraria information simple and enjoyable.
            </p>
        </div>
    </section>

    <div class="two-col mt-4">

        <section class="paper-panel">
            <h2>Our Purpose</h2>

            <p>
                This website organizes introductory information about Terraria into clear sections, including items, modifiers, biomes, bosses, NPCs, crafting and world exploration.
            </p>
        </section>

        <section class="paper-panel">
            <h2>What This Project Uses</h2>

            <ul class="info-list">
                <li>HTML for page structure</li>
                <li>Bootstrap 5 for responsive layout</li>
                <li>CSS for the pixel-art-inspired theme</li>
                <li>PHP for reusable page components</li>
                <li>PHP arrays for the sample content</li>
                <li>Terraria Wiki API for images</li>
                <li>JavaScript for animations</li>
            </ul>
        </section>

    </div>

    <section class="paper-panel mt-4">
        <h2>Disclaimer</h2>

        <p>
            Terraria is a game developed by Re-Logic. This is an independent fan-made educational website and is not affiliated with, sponsored by or endorsed by Re-Logic. Game names and related marks belong to their respective owners. Images are loaded from the Terraria Wiki API; Terraria artwork belongs to Re-Logic and the wiki contributors.
        </p>
    </section>

</main>

<?php include '../includes/footer.php'; ?>