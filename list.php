<?php
require_once __DIR__ . '/includes/functions.php';
$search = trim($_GET['search'] ?? '');
$categoryFilter = trim($_GET['category'] ?? '');
$locationFilter = trim($_GET['location'] ?? '');
$typeFilter = $_GET['type'] ?? '';
$statusFilter = $_GET['status'] ?? '';
$mineOnly = isset($_GET['mine']) && isLoggedIn();
$where = "1=1";
$params = [];
if ($search !== '') {
    $where .= " AND (i.title LIKE ? OR i.description LIKE ? OR i.category LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($categoryFilter !== '') {
    $where .= " AND i.category LIKE ?";
    $params[] = "%$categoryFilter%";
}
if ($locationFilter !== '') {
    $where .= " AND i.location LIKE ?";
    $params[] = "%$locationFilter%";
}
if ($typeFilter !== '') {
    $where .= " AND i.type = ?";
    $params[] = $typeFilter;
}
if ($statusFilter !== '') {
    $where .= " AND i.status = ?";
    $params[] = $statusFilter;
}
if ($mineOnly) {
    $where .= " AND i.user_id = ?";
    $params[] = $_SESSION['user_id'];
}
$countQuery = "SELECT COUNT(*) FROM items i WHERE $where";
$stmt = $pdo->prepare($countQuery);
$stmt->execute($params);
$totalCount = $stmt->fetchColumn();
$query = "SELECT i.*, u.username FROM items i JOIN users u ON i.user_id = u.id WHERE $where ORDER BY i.created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$items = $stmt->fetchAll();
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
$pageTitle = 'Objets';
require_once __DIR__ . '/includes/header.php';
?>
<div class="card-header" style="margin-bottom: 20px;">
    <h2 class="card-title">📋 Objets perdus & trouvés</h2>
    <?php if (isLoggedIn()): ?>
        <a href="post_item.php" class="btn btn-primary">+ Publier</a>
    <?php endif; ?>
</div>
<div class="card">
    <form method="GET" action="" class="search-bar">
        <input type="text" name="search" placeholder="Rechercher..." value="<?= clean($search) ?>">
        <input type="text" name="category" placeholder="Catégorie" value="<?= clean($categoryFilter) ?>">
        <input type="text" name="location" placeholder="Lieu" value="<?= clean($locationFilter) ?>">
        <select name="type">
            <option value="">-- Type --</option>
            <option value="lost" <?= $typeFilter === 'lost' ? 'selected' : '' ?>>Perdu</option>
            <option value="found" <?= $typeFilter === 'found' ? 'selected' : '' ?>>Trouvé</option>
        </select>
        <select name="status">
            <option value="">-- Statut --</option>
            <option value="posted" <?= $statusFilter === 'posted' ? 'selected' : '' ?>>Publié</option>
            <option value="recovered" <?= $statusFilter === 'recovered' ? 'selected' : '' ?>>Récupéré</option>
        </select>
        <button type="submit" class="btn btn-primary">Filtrer</button>
        <?php if ($search || $categoryFilter || $locationFilter || $typeFilter || $statusFilter): ?>
            <a href="list.php" class="btn btn-secondary">Réinitialiser</a>
        <?php endif; ?>
    </form>
    <?php if (empty($items)): ?>
        <div class="empty-state">
            <div class="empty-state-icon">📭</div>
            <p>Aucun objet trouvé. <a href="post_item.php">Publier un objet</a></p>
        </div>
    <?php else: ?>
        <p style="margin-bottom: 16px; color: #6b7280;"><?= $totalCount ?> objet(s) trouvé(s)</p>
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
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
