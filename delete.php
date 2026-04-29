<?php
require_once __DIR__ . '/includes/functions.php';
requireAuth();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$token = $_GET['csrf'] ?? '';
if (!$id || !verifyCsrf($token)) {
    flash('error', "Requête invalide.");
    header('Location: list.php');
    exit;
}
$stmt = $pdo->prepare("SELECT photo FROM items WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$item = $stmt->fetch();
if (!$item) {
    flash('error', "Objet introuvable ou vous n'êtes pas le propriétaire.");
    header('Location: list.php');
    exit;
}
if ($item['photo'] && file_exists(__DIR__ . '/' . $item['photo'])) {
    unlink(__DIR__ . '/' . $item['photo']);
}
$stmt = $pdo->prepare("DELETE FROM items WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
if ($stmt->rowCount() > 0) {
    flash('success', "Publication supprimée avec succès.");
} else {
    flash('error', "Objet introuvable.");
}
header('Location: list.php');
exit;
