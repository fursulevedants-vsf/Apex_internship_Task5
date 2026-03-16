<?php

include "config.php";

Auth::guard('delete');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Auth::verifyCsrf($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    die("CSRF token validation failed or invalid request method.");
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

try {
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = :id AND user_id = :user_id");
    $stmt->execute([
        'id'      => $id,
        'user_id' => $_SESSION['user_id']
    ]);
    header("Location: index.php?msg=deleted");
    exit;
} catch (PDOException $e) {
    error_log("Delete failed: " . $e->getMessage());
    die("An error occurred while deleting the post. Please try again later.");
}

header("Location: index.php?msg=deleted");
exit;
?>