<?php require __DIR__ . '/partials/header.html.php'; ?>
    <main class="container page-content">
        <div class="page-header">
            <div>
                <h1>My pantry</h1>
                <p class="text-muted"><?= (int) $expiringSoon ?> items expiring soon, <?= count($products) ?> items in total.</p>
            </div>
            <a href="/pantry/add" class="btn-primary">+ Add product</a>
        </div>

        <section aria-labelledby="products-heading">
            <h2 id="products-heading">Products (most urgent first)</h2>
            <?php if ($products === []): ?>
                <article class="product-card">
                    <p class="text-muted">Your pantry is empty. Add your first product to start tracking expiration dates.</p>
                </article>
            <?php else: ?>
                <div class="pantry-toolbar" aria-label="Filter pantry products">
                    <div class="pantry-search-box">
                        <label for="pantry-search" class="sr-only">Search products by name or category</label>
                        <input
                            type="search"
                            id="pantry-search"
                            placeholder="Search by product name or category..."
                            autocomplete="off"
                        >
                    </div>
                    <div class="filter-chips" role="group" aria-label="Filter by storage location">
                        <button type="button" class="filter-chip is-active" data-location-filter="all" aria-pressed="true">All</button>
                        <button type="button" class="filter-chip" data-location-filter="fridge" aria-pressed="false">Fridge</button>
                        <button type="button" class="filter-chip" data-location-filter="freezer" aria-pressed="false">Freezer</button>
                        <button type="button" class="filter-chip" data-location-filter="pantry" aria-pressed="false">Pantry</button>
                    </div>
                    <p id="pantry-visible-count" class="text-muted" aria-live="polite">
                        Showing <?= count($products) ?> of <?= count($products) ?> items
                    </p>
                </div>

                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                        <?php
                            $daysLeft = $product->getDaysLeft();
                            $badgeClass = 'badge-ok';
                            if ($daysLeft <= 1) {
                                $badgeClass = 'badge-danger';
                            } elseif ($daysLeft <= 4) {
                                $badgeClass = 'badge-warning';
                            }

                            if ($daysLeft < 0) {
                                $badgeLabel = 'Expired';
                            } elseif ($daysLeft === 0) {
                                $badgeLabel = 'Expires today';
                            } elseif ($daysLeft === 1) {
                                $badgeLabel = '1 day left';
                            } else {
                                $badgeLabel = $daysLeft . ' days left';
                            }
                        ?>
                        <article
                            class="product-card"
                            data-name="<?= htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8') ?>"
                            data-category="<?= htmlspecialchars($product->getCategory(), ENT_QUOTES, 'UTF-8') ?>"
                            data-location="<?= htmlspecialchars($product->getLocation(), ENT_QUOTES, 'UTF-8') ?>"
                        >
                            <div class="product-card-header">
                                <h3>
                                    <a href="/pantry/<?= (int) $product->getId() ?>">
                                        <?= htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8') ?>
                                    </a>
                                </h3>
                                <span class="badge <?= $badgeClass ?>">
                                    <?= htmlspecialchars($badgeLabel, ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </div>
                            <p class="text-muted">
                                <?= htmlspecialchars($product->getCategory(), ENT_QUOTES, 'UTF-8') ?> &bull;
                                <?= htmlspecialchars($product->getLocation(), ENT_QUOTES, 'UTF-8') ?> &bull;
                                Qty: <?= (int) $product->getQuantity() ?>
                            </p>
                        </article>
                    <?php endforeach; ?>
                </div>

                <article id="pantry-empty-filter" class="product-card" hidden>
                    <p class="text-muted">No products match your current search or filter.</p>
                </article>
            <?php endif; ?>
        </section>
    </main>
<?php require __DIR__ . '/partials/footer.html.php'; ?>
