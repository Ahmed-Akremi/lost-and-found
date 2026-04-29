<?php
require_once __DIR__ . '/includes/functions.php';
requireAuth();
$user = getCurrentUser();
$errors = [];
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $errors[] = "Token de sécurité invalide.";
    } else {
        $email = trim($_POST['email'] ?? '');
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "L'adresse email n'est pas valide.";
        }
        if (!empty($newPassword)) {
            if (strlen($newPassword) < 6) {
                $errors[] = "Le nouveau mot de passe doit contenir au moins 6 caractères.";
            }
            if ($newPassword !== $confirmPassword) {
                $errors[] = "Les mots de passe ne correspondent pas.";
            }
        }
        if (empty($errors)) {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $_SESSION['user_id']]);
            if ($stmt->fetch()) {
                $errors[] = "Cet email est déjà utilisé par un autre compte.";
            } else {
                if (!empty($newPassword)) {
                    $hash = password_hash($newPassword, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE users SET email = ?, password = ? WHERE id = ?");
                    $stmt->execute([$email, $hash, $_SESSION['user_id']]);
                } else {
                    $stmt = $pdo->prepare("UPDATE users SET email = ? WHERE id = ?");
                    $stmt->execute([$email, $_SESSION['user_id']]);
                }
                flash('success', "Profil mis à jour avec succès.");
                header('Location: profile.php');
                exit;
            }
        }
    }
}
$pageTitle = 'Mon Profil';
require_once __DIR__ . '/includes/header.php';
?>
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h2 class="card-title">👤 Mon Profil</h2>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $e): ?>
                <div><?= $e ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <div class="profile-info" style="margin-bottom: 24px;">
        <p><strong>Nom d'utilisateur :</strong> <?= clean($user['username']) ?></p>
        <p><strong>Membre depuis :</strong> <?= date('d/m/Y', strtotime($user['created_at'])) ?></p>
    </div>
    <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" class="form-control" required value="<?= clean($user['email']) ?>">
        </div>
        <hr style="margin: 24px 0; border: none; border-top: 1px solid #e5e7eb;">
        <p style="color: #6b7280; margin-bottom: 16px;"><strong>Modifier le mot de passe</strong> (laisser vide pour ne pas changer)</p>
        <div class="form-group">
            <label for="new_password">Nouveau mot de passe</label>
            <input type="password" id="new_password" name="new_password" class="form-control">
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirmer le nouveau mot de passe</label>
            <input type="password" id="confirm_password" name="confirm_password" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Mettre à jour le profil</button>
    </form>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
