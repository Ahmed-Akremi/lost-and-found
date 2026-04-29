<?php
require_once __DIR__ . '/includes/functions.php';
$stmt = $pdo->query("SELECT i.*, u.username FROM items i JOIN users u ON i.user_id = u.id ORDER BY i.created_at DESC LIMIT 6");
$recentItems = $stmt->fetchAll();
$pageTitle = 'Accueil';
require_once __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <h1>Lost & Found Campus</h1>
    <p>"J'ai perdu mes clés — quelqu'un les a trouvées !"<br>Retrouvez ou signalez des objets perdus sur le campus facilement.</p>
    <div class="btn-group" style="justify-content: center;">
        <a href="list.php" class="btn btn-primary">Parcourir les objets</a>
        <a href="post_item.php" class="btn btn-success">Publier un objet</a>
    </div>
</section>
<section class="features">
    <div class="feature-box">
        <div class="icon">📸</div>
        <h3>Publier un objet</h3>
        <p>Signalez un objet perdu ou trouvé avec photo, description et localisation.</p>
    </div>
    <div class="feature-box">
        <div class="icon">🔍</div>
        <h3>Recherche rapide</h3>
        <p>Retrouvez facilement les objets par catégorie, lieu ou date.</p>
    </div>
    <div class="feature-box">
        <div class="icon">📊</div>
        <h3>Tableau de bord</h3>
        <p>Suivez les statistiques et les publications récentes du campus.</p>
    </div>
    <div class="feature-box">
        <div class="icon">✅</div>
        <h3>Marquer comme retrouvé</h3>
        <p>Mettez à jour le statut lorsque l'objet est récupéré.</p>
    </div>
</section>
<section style="margin-top: 40px;">
    <div class="card-header">
        <h2 class="card-title">📌 Publications récentes</h2>
        <a href="list.php" class="btn btn-secondary btn-sm">Voir tout</a>
    </div>
    <?php if (empty($recentItems)): ?>
        <div class="empty-state">
            <div class="empty-state-icon">📭</div>
            <p>Aucune publication pour le moment. <a href="post_item.php">Soyez le premier à publier !</a></p>
        </div>
    <?php else: ?>
        <div class="items-grid">
            <?php foreach ($recentItems as $item): ?>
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
                            <?php if ($item['type'] === 'lost'): ?>
                                <span class="badge badge-lost">Perdu</span>
                            <?php else: ?>
                                <span class="badge badge-found">Trouvé</span>
                            <?php endif; ?>
                            <?php if ($item['status'] === 'recovered'): ?>
                                <span class="badge badge-recovered">Récupéré</span>
                            <?php endif; ?>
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
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
