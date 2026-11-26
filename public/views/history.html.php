<?php require __DIR__ . '/partials/header.html.php'; ?>
    <main class="container page-content">
        <div class="page-header">
            <div>
                <h1>History</h1>
                <p class="text-muted">Consumed and discarded products stored in PostgreSQL.</p>
            </div>
            <a href="/pantry" class="btn-primary">Back to Pantry</a>
        </div>

        <section class="product-card" aria-labelledby="log-heading">
            <h2 id="log-heading">Consumed and discarded products</h2>
            <?php if ($history === []): ?>
                <p class="text-muted">No consumed or discarded products yet.</p>
            <?php else: ?>
                <table class="history-table">
                    <thead>
                        <tr>
                            <th scope="col">Product</th>
                            <th scope="col">Category</th>
                            <th scope="col">Date</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($history as $entry): ?>
                            <?php
                                $dateValue = ($entry->getUpdatedAt() ?? $entry->getExpirationDate())->format('Y-m-d');
                                $isConsumed = $entry->getStatus() === 'consumed';
                            ?>
                            <tr>
                                <td>
                                    <a href="/pantry/<?= (int) $entry->getId() ?>">
                                        <?= htmlspecialchars($entry->getName(), ENT_QUOTES, 'UTF-8') ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($entry->getCategory(), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><time datetime="<?= htmlspecialchars($dateValue, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($dateValue, ENT_QUOTES, 'UTF-8') ?></time></td>
                                <td>
                                    <span class="badge <?= $isConsumed ? 'badge-ok' : 'badge-danger' ?>">
                                        <?= htmlspecialchars(ucfirst($entry->getStatus()), ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>
<?php require __DIR__ . '/partials/footer.html.php'; ?>
