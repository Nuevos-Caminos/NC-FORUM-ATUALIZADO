<?php
// feedback_functions.php - versão para PDO ($pdo)
require_once __DIR__ . '/../db.php';


// Inicialização de variáveis
$feedbacks = [];
$totalPages = 0;
$totalFeedbacks = 0;
$feedbacksPerPage = 10;

// Verificar conexão PDO
if (!isset($pdo)) {
    error_log("Erro: variável \$pdo não encontrada em feedback_functions.php");
    return;
}

// Página atual
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $feedbacksPerPage;

// -----------------------------------------------------------------------------
// 1. DELETAR FEEDBACK
// -----------------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_feedback_id'])) {

    $id = intval($_POST['delete_feedback_id']);

    try {
        // DELETE no post_tags
        $stmt = $pdo->prepare("DELETE FROM post_tags WHERE post_id = ?");
        $stmt->execute([$id]);

        // DELETE no posts
        $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
        $stmt->execute([$id]);

        // Redirecionamento correto para adminFeedback.php
        echo "
    <script>
        alert('Feedback excluido com sucesso!');
        window.location.href = '/pp/NC-main3/public/forum/adminFeedback.php';
    </script>
    ";  
        exit;
    } catch (Exception $e) {

        // Se der erro, mostra no log e volta para adm com erro
        echo "
    <script>
        alert('Erro ao excluir o feedback!');
        window.location.href = '/pp/NC-main3/public/forum/adminFeedback.php';
    </script>
";
exit;
    }
}


// -----------------------------------------------------------------------------
// 2. CONTAR TOTAL DE FEEDBACKS
// -----------------------------------------------------------------------------
$sql_count = "
    SELECT COUNT(*) AS total
FROM posts
WHERE tag_id IN (4, 5)
";

$stmt_count = $pdo->query($sql_count);
$row = $stmt_count->fetch(PDO::FETCH_ASSOC);

$totalFeedbacks = intval($row['total']);
$totalPages = max(1, ceil($totalFeedbacks / $feedbacksPerPage));

if ($page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $feedbacksPerPage;
}

// -----------------------------------------------------------------------------
// 3. BUSCAR FEEDBACKS (lista)
// -----------------------------------------------------------------------------
$sql_feedbacks = "
    SELECT 
    p.id,
    u.username AS user_display_name,
    p.content AS feedback_text,
    p.created_at
FROM posts p
JOIN users u ON p.user_id = u.id
WHERE p.tag_id IN (4, 5)
ORDER BY p.created_at DESC
LIMIT :offset, :limit
";

$stmt = $pdo->prepare($sql_feedbacks);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->bindValue(':limit', $feedbacksPerPage, PDO::PARAM_INT);
$stmt->execute();

$feedbacks = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
