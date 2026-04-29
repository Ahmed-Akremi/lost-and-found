<?php
require_once __DIR__ . '/includes/functions.php';
requireAuth();
$user = getCurrentUser();
$totalLost = $pdo->query("SELECT COUNT(*) FROM items WHERE type = 'lost'")->fetchColumn();
$totalFound = $pdo->query("SELECT COUNT(*) FROM items WHERE type = 'found'")->fetchColumn();
$totalRecovered = $pdo->query("SELECT COUNT(*) FROM items WHERE status = 'recovered'")->fetchColumn();
$myPosts = $pdo->prepare("SELECT COUNT(*) FROM items WHERE user_id = ?");
$myPosts->execute([$_SESSION['user_id']]);
$myPostsCount = $myPosts->fetchColumn();
$recent = $pdo->query("SELECT i.*, u.username FROM items i JOIN users u ON i.user_id = u.id ORDER BY i.created_at DESC LIMIT 5");
$recentItems = $recent->fetchAll();
$myItemsStmt = $pdo->prepare("SELECT * FROM items WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$myItemsStmt->execute([$_SESSION['user_id']]);
$myItems = $myItemsStmt->fetchAll();
function typeBadge(string $type): string {
    return match($type) {
        'lost' => '<span class="badge badge-lost">Perdu</span>',
        'found' => '<span class="badge badge-found">Trouvé</span>',
        default => '<span class="badge">' . $type . '</span>',
    };
}
function statusBadge(string $status): string {
    return match($status) {
        'posted' => '<span class="badge badge-progress">Publié</span>',
        'recovered' => '<span class="badge badge-recovered">Récupéré</span>',
        default => '<span class="badge">' . $status . '</span>',
    };
}
$pageTitle = 'Tableau de bord';
require_once __DIR__ . '/includes/header.php';
?>
<h1 style="margin-bottom: 24px;">Bonjour, <?= clean($user['username']) ?> !</h1>
<div class="stats-grid">
    <div class="stat-card">
        <h3><?= $totalLost ?></h3>
        <p>Objets perdus</p>
    </div>
    <div class="stat-card success">
        <h3><?= $totalFound ?></h3>
        <p>Objets trouvés</p>
    </div>
    <div class="stat-card warning">
        <h3><?= $totalRecovered ?></h3>
        <p>Récupérés</p>
    </div>
    <div class="stat-card" style="border-top: 4px solid var(--primary);">
        <h3><?= $myPostsCount ?></h3>
        <p>Mes publications</p>
    </div>
</div>
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Publications récentes</h2>
        <a href="post_item.php" class="btn btn-primary btn-sm">+ Publier</a>
    </div>
    <?php if (empty($recentItems)): ?>
        <p style="text-align: center; color: #6b7280; padding: 20px 0;">Aucune publication récente. <a href="post_item.php">Publier un objet</a>.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Type</th>
                        <th>Catégorie</th>
                        <th>Lieu</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentItems as $item): ?>
                        <tr>
                            <td><a href="detail.php?id=<?= $item['id'] ?>"><?= clean($item['title']) ?></a></td>
                            <td><?= typeBadge($item['type']) ?></td>
                            <td><?= clean($item['category']) ?></td>
                            <td><?= clean($item['location']) ?></td>
                            <td><?= statusBadge($item['status']) ?></td>
                            <td>
                                <a href="detail.php?id=<?= $item['id'] ?>" class="btn btn-sm btn-secondary">Détails</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div style="text-align: center; margin-top: 16px;">
            <a href="list.php" class="btn btn-secondary">Voir tous les objets</a>
        </div>
    <?php endif; ?>
</div>
<?php if (!empty($myItems)): ?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Mes publications</h2>
        <a href="list.php?mine=1" class="btn btn-secondary btn-sm">Voir tout</a>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Type</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($myItems as $item): ?>
                    <tr>
                        <td><a href="detail.php?id=<?= $item['id'] ?>"><?= clean($item['title']) ?></a></td>
                        <td><?= typeBadge($item['type']) ?></td>
                        <td><?= statusBadge($item['status']) ?></td>
                        <td>
                            <a href="edit.php?id=<?= $item['id'] ?>" class="btn btn-sm btn-primary">Modifier</a>
                            <?php if ($item['status'] !== 'recovered'): ?>
                                <a href="mark_recovered.php?id=<?= $item['id'] ?>&csrf=<?= csrfToken() ?>" class="btn btn-sm btn-success">Récupéré</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
