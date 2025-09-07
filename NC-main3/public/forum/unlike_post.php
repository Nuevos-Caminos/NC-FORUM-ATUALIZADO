<?php
session_start();
include('db.php');

$response = ['success' => false, 'message' => 'Erro desconhecido.'];

if (isset($_POST['post_id']) && isset($_SESSION['user_id'])) {
    $postId = $_POST['post_id'];
    $userId = $_SESSION['user_id'];

    // Lógica do banco de dados (permanece a mesma)
    $stmt = $pdo->prepare("DELETE FROM post_likes WHERE post_id = ? AND user_id = ?");
    $stmt->execute([$postId, $userId]);

    // Busca a nova contagem de likes
    $queryCount = "SELECT COUNT(*) FROM post_likes WHERE post_id = ?";
    $stmtCount = $pdo->prepare($queryCount);
    $stmtCount->execute([$postId]);
    $newLikesCount = (int)$stmtCount->fetchColumn();

    // NOVO: Gera o HTML do botão de "curtir" para substituir o antigo
    $newHtml = '
    <form action="like_post.php" method="POST" class="like-form" style="display:inline;">
      <input type="hidden" name="post_id" value="' . htmlspecialchars($postId) . '">
      <button type="submit" class="action-btn like-btn">
        <i class="far fa-heart"></i>
        <span>' . $newLikesCount . '</span>
      </button>
    </form>';

    // Resposta de sucesso com o novo HTML
    $response = [
        'success' => true,
        'newHtml' => $newHtml
    ];

} else {
    $response['message'] = 'Dados inválidos ou usuário não logado.';
}

header('Content-Type: application/json');
echo json_encode($response);
exit;
?>