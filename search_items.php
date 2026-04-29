<?php
require_once __DIR__ . '/includes/functions.php';

$category = trim($_GET['category'] ?? '');
$location = trim($_GET['location'] ?? '');
$date_posted = $_GET['date_posted'] ?? '';
$type = $_GET['type'] ?? '';

$where = "1=1";
$params = [];

if ($category !== '') {
    $where .= " AND i.category LIKE ?";
    $params[] = "%$category%";
}
if ($location !== '') {
    $where .= " AND i.location LIKE ?";
    $params[] = "%$location%";
}
if ($date_posted !== '') {
    $where .= " AND i.date_posted = ?";
    $params[] = $date_posted;
}
if ($type !== '') {
    $where .= " AND i.type = ?";
    $params[] = $type;
}

$items = [];
$hasSearch = $category !== '' || $location !== '' || $date_posted !== '' || $type !== '';

if ($hasSearch) {
    $query = "SELECT i.*, u.username FROM items i JOIN users u ON i.user_id = u.id WHERE $where ORDER BY i.created_at DESC";
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $items = $stmt->fetchAll();
}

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

$pageTitle = 'Recherche';
require_once __DIR__ . '/includes/header.php';
?>

<div class="card" style="max-width: 900px; margin: 0 auto;">
    <h2 class="card-title">🔍 Rechercher un objet</h2>

    <form method="GET" action="" class="search-bar" style="margin-bottom: 30px;">
        <input type="text" name="category" placeholder="Catégorie" value="<?= clean($category) ?>">
        <input type="text" name="location" placeholder="Lieu" value="<?= clean($location) ?>">
        <input type="date" name="date_posted" value="<?= clean($date_posted) ?>">
        <select name="type">
            <option value="">-- Type --</option>
            <option value="lost" <?= $type === 'lost' ? 'selected' : '' ?>>Perdu</option>
            <option value="found" <?= $type === 'found' ? 'selected' : '' ?>>Trouvé</option>
        </select>
        <button type="submit" class="btn btn-primary">Rechercher</button>
        <?php if ($hasSearch): ?>
            <a href="search_items.php" class="btn btn-secondary">Réinitialiser</a>
        <?php endif; ?>
    </form>

    <?php if ($hasSearch): ?>
        <?php if (empty($items)): ?>
            <div class="empty-state">
                <div class="empty-state-icon">🔍</div>
                <p>Aucun objet ne correspond à votre recherche.</p>
            </div>
        <?php else: ?>
            <p style="margin-bottom: 16px; color: #6b7280;"><?= count($items) ?> résultat(s)</p>
            <div class="items-grid">
                <?php foreach ($items as $item): ?>
                    <div class="item-card">
                        <?php if ($item['photo']): ?>
                            <img src="<?= clean($item['photo']) ?>" alt="Photo" class="item-card-image">
                        <?php else: ?>
                            <div class="item-card-image" style="display: flex; align-items: center; justify-content: center; background: #f3f4f6;">
                                <span style="font-size: 3rem;">📦</span>
                            </div>
                        <?php endif; ?>
                        <div class="item-card-body">
                            <div style="margin-bottom: 8px;">
                                <?= typeBadge($item['type']) ?>
                                <?= statusBadge($item['status']) ?>
                            </div>
                            <h3 class="item-card-title"><?= clean($item['title']) ?></h3>
                            <div class="item-card-meta">
                                <span>📁 <?= clean($item['category']) ?></span>
                                <span>📍 <?= clean($item['location']) ?></span>
                            </div>
                            <p style="color: #4b5563; font-size: 0.95rem; margin-bottom: 12px; flex: 1;">
                                <?= mb_substr(clean($item['description']), 0, 100) ?><?= mb_strlen($item['description']) > 100 ? '...' : '' ?>
                            </p>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <small style="color: #9ca3af;">par <?= clean($item['username']) ?></small>
                                <a href="detail.php?id=<?= $item['id'] ?>" class="btn btn-sm btn-primary">Détails</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-state-icon">🔍</div>
            <p>Utilisez les filtres ci-dessus pour rechercher un objet.</p>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

