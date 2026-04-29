<?php
require_once __DIR__ . '/includes/functions.php';
requireGuest();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $errors[] = "Token de sécurité invalide.";
    } else {
        $identifier = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($identifier === '' || $password === '') {
            $errors[] = "Veuillez renseigner vos identifiants.";
        } else {
            $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = ? OR email = ? LIMIT 1");
            $stmt->execute([$identifier, $identifier]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($password, $user['password'])) {
                $errors[] = "Identifiants invalides.";
            } else {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $user['id'];
                flash('success', "Connexion réussie !");
                header('Location: dashboard.php');
                exit;
            }
        }
    }
}

$minimalLayout = true;
$pageTitle = 'Connexion';
require_once __DIR__ . '/includes/header.php';
?>
<div class="card" style="max-width: 500px; margin: 0 auto;">
    <h2 class="card-title">🔐 Connexion</h2>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $e): ?>
                <div>
                    <?= $e ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <div class="form-group">
            <label for="username">Nom d'utilisateur ou Email</label>
            <input type="text" id="username" name="username" class="form-control" required autofocus value="<?= clean($_POST['username'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%;">Se connecter</button>
    </form>
    <p style="text-align: center; margin-top: 20px;">
        Pas encore de compte ? <a href="signup.php">S'inscrire</a>
    </p>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>