<?php
require_once __DIR__ . '/includes/functions.php';
requireAuth();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$token = $_GET['csrf'] ?? '';

if (!$id || !verifyCsrf($token)) {
    flash('error', "Requête invalide.");
    header('Location: dashboard.php');
    exit;
}

$stmt = $pdo->prepare("UPDATE items SET status = 'recovered' WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);

if ($stmt->rowCount() > 0) {
    flash('success', "Objet marqué comme récupéré !");
} else {
    flash('error', "Objet introuvable ou vous n'êtes pas le propriétaire.");
}

header('Location: dashboard.php');
exit;

