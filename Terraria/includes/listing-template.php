<?php

require __DIR__ . '/../data/content.php';
require_once __DIR__ . '/images.php';

$assetPrefix = '../';
$pageTitle = $listingTitle;
$current = $listingNav;

include __DIR__ . '/header.php';

$search = trim($_GET['q'] ?? '');

$filtered = array_filter($listingData, function($entry) use ($search) {

    if ($search === '') {
        return true;
    }

    return stripos($entry['name'], $search) !== false ||
           stripos($entry['type'], $search) !== false ||
           stripos($entry['description'], $search) !== false;

});

$imageMap = entryImageMap($filtered);   // one API request for the whole page

?>

<main class="container-main">

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2">

        <div>

            <h1 class="section-title mt-0">
                <?= htmlspecialchars($listingTitle) ?>
            </h1>

            <p class="small-note">
                <?= htmlspecialchars($listingIntro) ?>
            </p>

        </div>

        <span class="tag">
            <?= count($filtered) ?> entries
        </span>

    </div>

    <form class="search-box" method="get">

        <input
            type="search"
            name="q"
            value="<?= htmlspecialchars($search) ?>"
            placeholder="Search <?= strtolower(htmlspecialchars($listingTitle)) ?>..."
        >

        <button type="submit">Search</button>

        <?php if ($search !== ''): ?>

            <a class="pixel-btn secondary" href="<?= basename($_SERVER['PHP_SELF']) ?>">
                Clear
            </a>

        <?php endif; ?>

    </form>

    <div class="card-grid">

        <?php foreach ($filtered as $entry): ?>

            <article class="game-card">

                <img
                    src="<?= htmlspecialchars(entryImage($entry, $imageMap)) ?>"
                    alt="<?= htmlspecialchars($entry['name']) ?>"
                    loading="lazy"
                    referrerpolicy="no-referrer"
                    onerror="this.onerror=null;this.src=this.dataset.fallback;"
                    data-fallback="<?= htmlspecialchars(imgPlaceholder($entry['name'])) ?>"
                >

                <div class="card-body">

                    <span class="tag">
                        <?= htmlspecialchars($entry['type']) ?>
                    </span>

                    <h3 class="mt-2">
                        <?= htmlspecialchars($entry['name']) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($entry['description']) ?>
                    </p>

                    <details>

                        <summary class="fw-bold">Read details</summary>

                        <p class="mt-2">
                            <?= htmlspecialchars($entry['detail']) ?>
                        </p>

                    </details>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

    <?php if (count($filtered) === 0): ?>

        <div class="empty-state mt-3">
            No matching entries found. Try another search.
        </div>

    <?php endif; ?>

</main>

<?php include __DIR__ . '/footer.php'; ?>