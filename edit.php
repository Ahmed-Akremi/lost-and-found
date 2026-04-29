<?php
require_once __DIR__ . '/includes/functions.php';
requireAuth();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: list.php');
    exit;
}
$stmt = $pdo->prepare("SELECT * FROM items WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$item = $stmt->fetch();
if (!$item) {
    flash('error', "Objet introuvable ou vous n'êtes pas le propriétaire.");
    header('Location: list.php');
    exit;
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $errors[] = "Token de sécurité invalide.";
    } else {
        $type = $_POST['type'] ?? '';
        $title = trim($_POST['title'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $date_posted = $_POST['date_posted'] ?? date('Y-m-d');
        if (empty($title)) {
            $errors[] = "Le titre est obligatoire.";
        }
        if (empty($category)) {
            $errors[] = "La catégorie est obligatoire.";
        }
        if (empty($location)) {
            $errors[] = "Le lieu est obligatoire.";
        }
        if (!in_array($type, ['lost', 'found'], true)) {
            $errors[] = "Le type est invalide.";
        }
        $photo = $item['photo'];
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $filename = uniqid('item_') . '.' . strtolower($ext);
            $target = $uploadDir . $filename;
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array(strtolower($ext), $allowed)) {
                $errors[] = "Format d'image non autorisé (jpg, png, gif, webp).";
            } elseif (!move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
                $errors[] = "Erreur lors de l'upload de la photo.";
            } else {
                if ($photo && file_exists(__DIR__ . '/' . $photo)) {
                    unlink(__DIR__ . '/' . $photo);
                }
                $photo = 'uploads/' . $filename;
            }
        }
        if (empty($errors)) {
            $stmt = $pdo->prepare("UPDATE items SET type = ?, title = ?, category = ?, description = ?, photo = ?, location = ?, date_posted = ? WHERE id = ? AND user_id = ?");
            $stmt->execute([
                $type,
                $title,
                $category,
                $description,
                $photo,
                $location,
                $date_posted,
                $id,
                $_SESSION['user_id']
            ]);
            flash('success', "Objet mis à jour avec succès !");
            header('Location: detail.php?id=' . $id);
            exit;
        }
    }
}
$pageTitle = 'Modifier un objet';
require_once __DIR__ . '/includes/header.php';
?>
<div class="card" style="max-width: 700px; margin: 0 auto;">
    <h2 class="card-title">✏️ Modifier l'objet</h2>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $e): ?>
                <div><?= $e ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <form method="POST" action="" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <div class="form-group">
            <label for="type">Type *</label>
            <select id="type" name="type" class="form-control" required>
                <option value="lost" <?= ($item['type'] === 'lost') ? 'selected' : '' ?>>🙁 Perdu</option>
                <option value="found" <?= ($item['type'] === 'found') ? 'selected' : '' ?>>😊 Trouvé</option>
            </select>
        </div>
        <div class="form-group">
            <label for="title">Titre *</label>
            <input type="text" id="title" name="title" class="form-control" required value="<?= clean($_POST['title'] ?? $item['title']) ?>">
        </div>
        <div class="form-group">
            <label for="category">Catégorie *</label>
            <input type="text" id="category" name="category" class="form-control" required value="<?= clean($_POST['category'] ?? $item['category']) ?>">
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" class="form-control"><?= clean($_POST['description'] ?? $item['description']) ?></textarea>
        </div>
        <div class="form-group">
            <label for="location">Lieu *</label>
            <input type="text" id="location" name="location" class="form-control" required value="<?= clean($_POST['location'] ?? $item['location']) ?>">
        </div>
        <div class="form-group">
            <label for="date_posted">Date</label>
            <input type="date" id="date_posted" name="date_posted" class="form-control" value="<?= clean($_POST['date_posted'] ?? $item['date_posted']) ?>">
        </div>
        <?php if ($item['photo']): ?>
            <div class="form-group">
                <label>Photo actuelle</label>
                <div>
                    <img src="<?= clean($item['photo']) ?>" alt="Photo actuelle" style="max-width: 200px; border-radius: 8px;">
                </div>
            </div>
        <?php endif; ?>
        <div class="form-group">
            <label for="photo">Nouvelle photo (laisser vide pour conserver l'actuelle)</label>
            <input type="file" id="photo" name="photo" class="form-control" accept="image/*">
        </div>
        <div class="btn-group">
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <a href="detail.php?id=<?= $item['id'] ?>" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
