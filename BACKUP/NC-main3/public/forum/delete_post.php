<?php
session_start();
include('db.php');

// Verificar se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Verificar se o ID do post foi passado via POST
if (isset($_POST['id'])) {
    $postId = $_POST['id'];

    try {
        $pdo->beginTransaction();

        // Excluir as respostas associadas ao post
        $deleteRepliesQuery = "DELETE FROM replies WHERE post_id = ?";
        $stmtDeleteReplies = $pdo->prepare($deleteRepliesQuery);
        $stmtDeleteReplies->execute([$postId]);

        // Excluir o post
        $deletePostQuery = "DELETE FROM posts WHERE id = ?";
        $stmtDeletePost = $pdo->prepare($deletePostQuery);
        $stmtDeletePost->execute([$postId]);

        $pdo->commit();

        $_SESSION['success_message'] = "Tu publicación fue eliminada exitosamente.";
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        echo "Erro: " . $e->getMessage();
    }
} else {
    echo "ID do post não fornecido.";
}
?>
