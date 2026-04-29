<?php
require_once __DIR__ . '/includes/functions.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    flash('error', "Objet introuvable.");
    header('Location: list.php');
    exit;
}
$stmt = $pdo->prepare("SELECT i.*, u.username, u.email FROM items i JOIN users u ON i.user_id = u.id WHERE i.id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();
if (!$item) {
    flash('error', "Objet introuvable.");
    header('Location: list.php');
    exit;
}
$isOwner = isLoggedIn() && $item['user_id'] == ($_SESSION['user_id'] ?? 0);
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
$pageTitle = clean($item['title']);
require_once __DIR__ . '/includes/header.php';
?>
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header">
        <div>
            <?= typeBadge($item['type']) ?> <?= statusBadge($item['status']) ?>
        </div>
        <div class="btn-group">
            <?php if ($isOwner): ?>
                <a href="edit.php?id=<?= $item['id'] ?>" class="btn btn-sm btn-primary">Modifier</a>
                <?php if ($item['status'] !== 'recovered'): ?>
                    <a href="mark_recovered.php?id=<?= $item['id'] ?>&csrf=<?= csrfToken() ?>" class="btn btn-sm btn-success">Marquer récupéré</a>
                <?php endif; ?>
                <a href="delete.php?id=<?= $item['id'] ?>&csrf=<?= csrfToken() ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cette publication ?')">Supprimer</a>
            <?php endif; ?>
        </div>
    </div>
    <?php if ($item['photo']): ?>
        <img src="<?= clean($item['photo']) ?>" alt="Photo de l'objet" class="item-detail-photo">
    <?php endif; ?>
    <h2 style="margin-bottom: 16px;"><?= clean($item['title']) ?></h2>
    <div class="item-detail-meta">
        <div class="item-detail-meta-box">
            <strong>Catégorie</strong>
            <?= clean($item['category']) ?>
        </div>
        <div class="item-detail-meta-box">
            <strong>Lieu</strong>
            <?= clean($item['location']) ?>
        </div>
        <div class="item-detail-meta-box">
            <strong>Date</strong>
            <?= date('d/m/Y', strtotime($item['date_posted'])) ?>
        </div>
        <div class="item-detail-meta-box">
            <strong>Publié par</strong>
            <?= clean($item['username']) ?>
        </div>
    </div>
    <div class="task-description">
        <?= nl2br($item['description'] ? clean($item['description']) : '<em style="color: #9ca3af;">Aucune description</em>') ?>
    </div>
    <div style="text-align: center;">
        <a href="list.php" class="btn btn-secondary">← Retour à la liste</a>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
