<?php
session_start();
include('db.php');

// Verifica se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Verifica se o ID da resposta foi enviado via POST
if (isset($_POST['id'])) {
    $replyId = $_POST['id'];

    // Verificar se a resposta pertence ao usuário logado
    $query = "SELECT user_id FROM replies WHERE id = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$replyId]);
    $reply = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($reply && $reply['user_id'] == $_SESSION['user_id']) {
        // Deletar a resposta
        $deleteQuery = "DELETE FROM replies WHERE id = ?";
        $deleteStmt = $pdo->prepare($deleteQuery);
        $deleteStmt->execute([$replyId]);

        $_SESSION['success_message'] = "Tu respuesta fue eliminada exitosamente.";

        // Redireciona de volta para a página anterior
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    } else {
        echo "Você não tem permissão para excluir esta resposta.";
        exit;
    }
} else {
    echo "ID da resposta não fornecido.";
    exit;
}
?>
