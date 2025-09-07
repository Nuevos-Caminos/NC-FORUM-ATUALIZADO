<?php
// includes/post_functions.php
// Arquivo preparado para ser incluído em páginas que precisam de posts/tags/likes/replies
// Versão corrigida para evitar: "Undefined variable $tagFilter" e duplicatas

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../db.php'; // ajuste o caminho se necessário

// -- configuração básica de paginação e filtro de tag --
$postsPerPage = 3;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $postsPerPage;

// Recupera o ID da tag filtrada (se houver) ANTES de montar as queries que o usam
$tagFilter = isset($_GET['tag_id']) && $_GET['tag_id'] !== '' ? (int) $_GET['tag_id'] : 0;

// -- ações via POST (editar/excluir) --
// Atenção: dependendo de onde você inclui esse arquivo, pode preferir mover esse bloco para um arquivo handler separado.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Editar post
        if (isset($_POST['edit_post'])) {
            $postId = (int) ($_POST['post_id'] ?? 0);
            $content = trim($_POST['content'] ?? '');
            if ($postId && $content !== '') {
                $q = "UPDATE posts SET content = ? WHERE id = ?";
                $stmt = $pdo->prepare($q);
                $stmt->execute([$content, $postId]);
                $_SESSION['sucess_message'] = "Post atualizado com sucesso.";
            } else {
                $_SESSION['alert_message'] = "Dados inválidos para editar post.";
            }
            header("Location: " . $_SERVER['REQUEST_URI']);
            exit;
        }

        // Deletar post (e suas replies)
        if (isset($_POST['delete_post'])) {
            $postId = (int) ($_POST['post_id'] ?? 0);
            if ($postId) {
                $pdo->beginTransaction();
                $stmt = $pdo->prepare("DELETE FROM replies WHERE post_id = ?");
                $stmt->execute([$postId]);

                // Se tiver post_images, post_tags, post_likes, também recomendamos limpar
                $stmt = $pdo->prepare("DELETE FROM post_images WHERE post_id = ?");
                $stmt->execute([$postId]);
                $stmt = $pdo->prepare("DELETE FROM post_tags WHERE post_id = ?");
                $stmt->execute([$postId]);
                $stmt = $pdo->prepare("DELETE FROM post_likes WHERE post_id = ?");
                $stmt->execute([$postId]);

                $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
                $stmt->execute([$postId]);
                $pdo->commit();
                $_SESSION['sucess_message'] = "Post e respostas excluídos com sucesso.";
            } else {
                $_SESSION['alert_message'] = "ID de post inválido para exclusão.";
            }
            header("Location: " . $_SERVER['REQUEST_URI']);
            exit;
        }

        // Editar tag (admin)
        if (isset($_POST['edit_tag'])) {
            $tagId = (int) ($_POST['tag_id'] ?? 0);
            $name = trim($_POST['tag_name'] ?? '');
            if ($tagId && $name !== '') {
                $stmt = $pdo->prepare("UPDATE tags SET name = ? WHERE id = ?");
                $stmt->execute([$name, $tagId]);
                $_SESSION['sucess_message'] = "Tag atualizada.";
            } else {
                $_SESSION['alert_message'] = "Dados inválidos para editar tag.";
            }
            header("Location: " . $_SERVER['REQUEST_URI']);
            exit;
        }

    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        // Logar o erro em produção seria ideal
        $_SESSION['alert_message'] = "Erro ao processar ação: " . $e->getMessage();
        header("Location: " . $_SERVER['REQUEST_URI']);
        exit;
    }
}

// -- queries fixas utilizadas pela view --

// Tags
$queryTags = "SELECT * FROM tags ORDER BY name";
$stmtTags = $pdo->prepare($queryTags);
$stmtTags->execute();
$tags = $stmtTags->fetchAll(PDO::FETCH_ASSOC) ?: [];

// Query auxiliar para tags por post
$queryPostTags = "SELECT t.id, t.name FROM tags t
                  JOIN post_tags pt ON t.id = pt.tag_id
                  WHERE pt.post_id = ?";

// Likes / user like / replies
$queryLikes = "SELECT COUNT(*) FROM post_likes WHERE post_id = ?";
$queryUserLike = "SELECT 1 FROM post_likes WHERE post_id = ? AND user_id = ?";
$queryReplies = "SELECT r.*, u.username AS reply_username
                 FROM replies r
                 JOIN users u ON r.user_id = u.id
                 WHERE r.post_id = ?
                 ORDER BY r.created_at DESC";

// Top posts (top 3 by likes) - com imagem e optional profile
$queryTopPosts = "
    SELECT p.*, u.username, up.profile_image, pi.image_path, COUNT(pl.post_id) AS likes_count
    FROM posts p
    JOIN users u ON p.user_id = u.id
    LEFT JOIN user_profiles up ON u.id = up.user_id
    LEFT JOIN post_likes pl ON p.id = pl.post_id
    LEFT JOIN post_images pi ON p.id = pi.post_id
    GROUP BY p.id
    ORDER BY likes_count DESC
    LIMIT 3";
$stmtTopPosts = $pdo->prepare($queryTopPosts);
$stmtTopPosts->execute();
$topPosts = $stmtTopPosts->fetchAll(PDO::FETCH_ASSOC) ?: [];

// Recent posts (com filtro de tag opcional) e paginação
$recentBase = "
    SELECT p.*, u.username, up.profile_image, pi.image_path, COUNT(pl.post_id) AS likes_count
    FROM posts p
    JOIN users u ON p.user_id = u.id
    LEFT JOIN user_profiles up ON u.id = up.user_id
    LEFT JOIN post_likes pl ON p.id = pl.post_id
    LEFT JOIN post_images pi ON p.id = pi.post_id
    LEFT JOIN post_tags pt ON p.id = pt.post_id
    LEFT JOIN tags t ON pt.tag_id = t.id
";

if ($tagFilter && $tagFilter > 0) {
    $recentSql = $recentBase . " WHERE t.id = :tag_id GROUP BY p.id ORDER BY p.created_at DESC LIMIT :offset, :limit";
    $stmtRecent = $pdo->prepare($recentSql);
    $stmtRecent->bindValue(':tag_id', $tagFilter, PDO::PARAM_INT);
} else {
    $recentSql = $recentBase . " GROUP BY p.id ORDER BY p.created_at DESC LIMIT :offset, :limit";
    $stmtRecent = $pdo->prepare($recentSql);
}
$stmtRecent->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
$stmtRecent->bindValue(':limit', (int)$postsPerPage, PDO::PARAM_INT);
$stmtRecent->execute();
$recentPosts = $stmtRecent->fetchAll(PDO::FETCH_ASSOC) ?: [];

// Total posts (para paginação) - se filtrado por tag, contar corretamente
if ($tagFilter && $tagFilter > 0) {
    $countSql = "SELECT COUNT(DISTINCT p.id) FROM posts p
                 JOIN post_tags pt ON p.id = pt.post_id
                 WHERE pt.tag_id = :tag_id";
    $stmtCount = $pdo->prepare($countSql);
    $stmtCount->execute([':tag_id' => $tagFilter]);
    $totalPosts = (int) $stmtCount->fetchColumn();
} else {
    $countSql = "SELECT COUNT(*) FROM posts";
    $stmtCount = $pdo->prepare($countSql);
    $stmtCount->execute();
    $totalPosts = (int) $stmtCount->fetchColumn();
}
$totalPages = max(1, (int) ceil($totalPosts / $postsPerPage));

// Função utilitária para formatar datas (mantive em espanhol conforme seu código)
function formatDate($date) {
    setlocale(LC_TIME, 'es_ES.UTF-8', 'es_ES', 'es');
    $timestamp = strtotime($date);
    $diff = time() - $timestamp;
    $days = floor($diff / (60 * 60 * 24));
    if ($days == 0) {
        return "Publicado hoy";
    } else {
        return "Publicado | " . strftime('%d de %B', $timestamp);
    }
}

// Mensagens de sessão (se houver) — mantém compatibilidade com seu código atual
if (isset($_SESSION['restricted_message'])) {
    echo '<div id="message" class="message-restricao">';
    echo $_SESSION['restricted_message'];
    echo '</div>';
    unset($_SESSION['restricted_message']);
}

if (isset($_SESSION['sucess_message'])) {
    echo '<div id="message" class="message-sucesso">';
    echo $_SESSION['sucess_message'];
    echo '</div>';
    unset($_SESSION['sucess_message']);
}

if (isset($_SESSION['alert_message'])) {
    echo '<div id="message" class="message-alerta">';
    echo $_SESSION['alert_message'];
    echo '</div>';
    unset($_SESSION['alert_message']);
}

// Exportar variáveis úteis para a view (já estão em escopo do include):
// $tags, $topPosts, $recentPosts, $queryPostTags, $queryReplies, $queryLikes, $queryUserLike, $postsPerPage, $page, $totalPages
$queryPostTags = $queryPostTags ?? "SELECT t.name FROM tags t JOIN post_tags pt ON t.id = pt.tag_id WHERE pt.post_id = ?";
$queryReplies = $queryReplies ?? "SELECT r.*, u.username AS reply_username FROM replies r JOIN users u ON r.user_id = u.id WHERE r.post_id = ? ORDER BY r.created_at DESC";
$queryLikes = $queryLikes ?? "SELECT COUNT(*) FROM post_likes WHERE post_id = ?";
$queryUserLike = $queryUserLike ?? "SELECT 1 FROM post_likes WHERE post_id = ? AND user_id = ?";

return; // fim do include
?>