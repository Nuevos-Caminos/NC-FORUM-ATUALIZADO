<?php
session_start();
include('db.php');

$response = ['success' => false, 'message' => 'Erro desconhecido.'];

if (isset($_POST['post_id']) && isset($_SESSION['user_id'])) {
    $postId = $_POST['post_id'];
    $userId = $_SESSION['user_id'];

    // Lógica do banco de dados (permanece a mesma)
    $queryCheck = "SELECT 1 FROM post_likes WHERE post_id = ? AND user_id = ?";
    $stmtCheck = $pdo->prepare($queryCheck);
    $stmtCheck->execute([$postId, $userId]);
    
    if (!$stmtCheck->fetchColumn()) {
        $queryInsert = "INSERT INTO post_likes (post_id, user_id) VALUES (?, ?)";
        $stmtInsert = $pdo->prepare($queryInsert);
        $stmtInsert->execute([$postId, $userId]);
    }

    // Busca a nova contagem de likes
    $queryCount = "SELECT COUNT(*) FROM post_likes WHERE post_id = ?";
    $stmtCount = $pdo->prepare($queryCount);
    $stmtCount->execute([$postId]);
    $newLikesCount = (int)$stmtCount->fetchColumn();

    // NOVO: Gera o HTML do botão de "descurtir" para substituir o antigo
    $newHtml = '
    <form action="unlike_post.php" method="POST" class="like-form" style="display:inline;">
      <input type="hidden" name="post_id" value="' . htmlspecialchars($postId) . '">
      <button type="submit" class="action-btn like-btn">
        <i class="fas fa-heart" style="color:#162e44;"></i>
        <span>' . $newLikesCount . '</span>
      </button>
    </form>';

    // Resposta de sucesso com o novo HTML
    $response = [
        'success' => true,
        'newHtml' => $newHtml
    ];

} else {
    $response['message'] = 'Dados inválidos.';
}

header('Content-Type: application/json');
echo json_encode($response);
exit;
?>