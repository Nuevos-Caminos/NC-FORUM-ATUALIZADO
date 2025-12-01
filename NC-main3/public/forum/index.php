<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include('includes/post_functions.php'); // Funções e queries


// Página atual
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// Verificando a página mínima e máxima
if ($page < 1) $page = 1;
if ($page > $totalPages) $page = $totalPages;

// Calculando o limite/offset (se for usado na consulta)
$offset = ($page - 1) * $postsPerPage;

// Busca a foto de perfil do usuário logado para o formulário de postagem
$currentUserProfileImage = null;
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT profile_image FROM user_profiles WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $currentUserProfileImage = $stmt->fetchColumn(); // Retorna null se não tiver
}


$query = "
    SELECT p.id, p.user_id, p.created_at, p.content, p.tag_id, u.username, up.profile_image, pi.image_path, t.name AS tag_name
    FROM posts p
    JOIN users u ON p.user_id = u.id
    LEFT JOIN user_profiles up ON u.id = up.user_id
    LEFT JOIN post_images pi ON pi.post_id = p.id
    LEFT JOIN tags t ON p.tag_id = t.id
    ORDER BY p.created_at DESC
    LIMIT $postsPerPage OFFSET $offset
";

// Limites de exibição de páginas
$maxLinks = 3;
$startPage = max(1, $page - floor($maxLinks / 2));
$endPage = min($totalPages, $startPage + $maxLinks - 1);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foro</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


    <link rel="stylesheet" href="css/Forum.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/foto.css">
    <link rel="stylesheet" href="css/popup.css">

    <style>
        .post-image { max-height: 420px; object-fit: cover; border-radius: .5rem; border: 1px solid #000000ff; }
        /* Estilo da paginação */
.pagination {
    display: flex;
    gap: 8px;
}

.pagination a.page-link {
    display: block;
    padding: 8px 14px;
    background-color: #f1f1f1;
    color: #0d6efd;
    text-decoration: none;
    border-radius: 5px;
    font-weight: 500;
    transition: all 0.2s ease;
    border: 1px solid #ddd;
}

.pagination a.page-link:hover {
    background-color: #162e44;
    color: #fff;
    border-color: #162e44;
}

.pagination a.page-link.active {
    background-color: #03b3a7;
    color: #fff;
    border-color: #03b3a7;
    cursor: default;
}

.nav-custom .navbar-brand {
    display: flex;
    align-items: center;
    font-weight: bold; /* Adiciona o peso da fonte */
    font-size: 1.1rem; /* Adiciona o tamanho da fonte */
    transition: color 0.3s ease; /* Mantém a transição de cor */
    color: #03b3a7;
}
.avatar-circle {
    width: 60px; /* Tamanho do círculo */
    height: 60px; /* Tamanho do círculo */
    border-radius: 50%; /* Faz a borda ser redonda */
    overflow: hidden; /* Corta qualquer parte da imagem que saia da borda */
    display: flex; /* Centraliza o conteúdo (a imagem ou a letra) */
    justify-content: center;
    align-items: center;
    background-color: #ddd; /* Cor de fundo para o círculo */
    color: #162e44;
    font-size: 1.5rem;
    flex-shrink: 0;
    border: 2px solid #03b3a7;
}

.avatar-circle img {
    width: 100%; /* Faz a imagem preencher toda a largura do círculo */
    height: 100%; /* Faz a imagem preencher toda a altura do círculo */
    object-fit: cover; /* Garante que a imagem cubra o círculo sem distorcer */
}

.post-header .avatar-circle {
    margin-right: 1px; /* Espaçamento entre o avatar e o nome de usuário */
}
    </style>
</head>
<body style="overflow-x:hidden;">
    <div id="particles-js" class="background-particles"></div>
    <?php include 'includes/navbar.php'; ?>
    <br><br><br><br>

    <div class="container">

        <h1>Fórum <br> Bem-vindo, <?= isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Usuário'; ?>!</h1>

        <div class="post post-form form-only">
            <form action="submit_post.php" method="POST" enctype="multipart/form-data">
                <div class="post-form-header">
                    <div class="avatar-circle">
    <?php if (!empty($currentUserProfileImage)): ?>
        <img src="uploads/profiles/<?= htmlspecialchars($currentUserProfileImage); ?>" alt="Avatar" class="profile-image">
    <?php elseif (!empty($_SESSION['username'])): ?>
        <span><?= strtoupper(substr($_SESSION['username'], 0, 1)); ?></span>
    <?php else: ?>
        <span>?</span>
    <?php endif; ?>
</div>


                    <textarea name="content" id="post-content" class="form-textarea" placeholder="Comparte tu historia..." required></textarea>

                    <div id="preview-container" class="preview-container">
                        <img id="preview" src="" alt="Preview" class="preview-image">
                        <button type="button" id="remove-preview" title="Remover imagem" class="remove-preview-btn">×</button>
                    </div>

                    <select name="tag_id" class="form-select" style="width: 190px;">
                        <option value="">Categoría...</option>
                        <?php foreach ($tags as $tag): ?>
                            <?php if (in_array($tag['id'], [1, 2, 3])): // só mostra Hogar, Empreabilidad e Consejos ?>
                                <option value="<?= $tag['id']; ?>"
                                    <?= (isset($post['tag_id']) && $post['tag_id'] == $tag['id']) ? 'selected' : '' ?>>
                                    <?= $tag['name']; ?>
                                </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>

                </div>

                <div class="post-form-footer">
                    <div class="form-icons">
                        <label for="image-upload"><i class="fas fa-image"></i></label>
                        <input type="file" name="image" id="image-upload" hidden accept="image/*">
                    </div>
                    <button type="submit" class="publish-btn">
                        <i class="fas fa-paper-plane"></i> Publicar
                    </button>
                </div>
            </form>
        </div>

        <h2 class="PL animated-text-hot">Top 3 publicaciones con más Likes</h2>

        <?php foreach ($topPosts as $post): ?>
            <div class="post" id="post-<?= $post['id']; ?>">
                <div class="post-content">
                    <div class="post-header" style="position:relative;">
                        <div class="post-form-header">
                    <div class="avatar-circle">
                    <?php if (!empty($post['profile_image'])): ?>
                        <img src="uploads/profiles/<?= htmlspecialchars($post['profile_image']); ?>" alt="Avatar" class="profile-image">
                    <?php elseif (!empty($post['username'])): ?>
                        <span><?= strtoupper(substr($post['username'], 0, 1)); ?></span>
                    <?php else: ?>
                        <span>?</span>
                    <?php endif; ?>
                </div>
            </div>


                        <h3 class="clickable-post" data-id="<?= $post['id']; ?>"><?= htmlspecialchars($post['username']); ?></h3>
                        <h6><?= formatDate($post['created_at']); ?></h6>
                        <?php if (!empty($post['tag_name'])): ?>
    <div class="tag-box">
        <?= htmlspecialchars($post['tag_name']); ?>
    </div>
<?php endif; ?>
                        <?php if ($post['user_id'] == $_SESSION['user_id']): ?>
                        <div class="post-options">
                            <button class="options-btn" aria-label="Opções do post">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <div class="options-menu">
                                <button
                                    class="btn btn-sm btn-outline-primary open-edit"
                                    data-type="post"
                                    data-id="<?= $post['id']; ?>"
                                    data-content="<?= htmlspecialchars($post['content'], ENT_QUOTES); ?>"
                                    data-tag="<?= isset($post['tag_id']) ? (int)$post['tag_id'] : ''; ?>"
                                >Editar</button>

                                <button
                                    class="btn btn-sm btn-outline-danger open-delete"
                                    data-type="post"
                                    data-id="<?= $post['id']; ?>"
                                >Borrar</button>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <p><?= nl2br(htmlspecialchars($post['content'])); ?></p>

                    <?php if (!empty($post['image_path'])): ?>
                    <div class="post-image-container">
                        <img src="uploads/<?= htmlspecialchars($post['image_path']); ?>" alt="Imagem da publicação" class="post-image">
                    </div>
                    <?php endif; ?>
                </div>

                <?php
                  // Tags do post
                  $stmtTagsPost = $pdo->prepare($queryPostTags);
                  $stmtTagsPost->execute([$post['id']]);
                  $tagsForPost = $stmtTagsPost->fetchAll();
                  if ($tagsForPost):
                ?>
                  <div class="tags">
                    <?php foreach ($tagsForPost as $tag): ?>
                      <div class="tag-box"><?= htmlspecialchars($tag['name']); ?></div>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>

                <div class="post-actions" id="like-section-<?= $post['id']; ?>">
    <?php
      // Likes
      $stmtLikes = $pdo->prepare($queryLikes);
      $stmtLikes->execute([$post['id']]);
      $likesCount = (int)$stmtLikes->fetchColumn();

      $stmtUserLike = $pdo->prepare($queryUserLike);
      $stmtUserLike->execute([$post['id'], $_SESSION['user_id']]);
      $userHasLiked = (bool)$stmtUserLike->fetchColumn();
    ?>

    <?php if ($userHasLiked): ?>
      <form action="unlike_post.php" method="POST" class="like-form" style="display:inline;">
        <input type="hidden" name="post_id" value="<?= $post['id']; ?>">
        <button type="submit" class="action-btn like-btn">
          <i class="fas fa-heart" style="color:#162e44;"></i>
          <span><?= $likesCount; ?></span>
        </button>
      </form>
    <?php else: ?>
      <form action="like_post.php" method="POST" class="like-form" style="display:inline;">
        <input type="hidden" name="post_id" value="<?= $post['id']; ?>">
        <button type="submit" class="action-btn like-btn">
          <i class="far fa-heart"></i>
          <span><?= $likesCount; ?></span>
        </button>
      </form>
    <?php endif; ?>

    <button class="action-btn comment-btn" data-id="<?= $post['id']; ?>">
      <i class="far fa-comment-alt"></i>
      <span>Comentario</span>
    </button>
</div>

                <div class="comments-section" id="comments-<?= $post['id']; ?>" style="display:none;margin-top:10px;">
                    <div class="responses">
                        <?php
                          $stmtReplies = $pdo->prepare($queryReplies);
                          $stmtReplies->execute([$post['id']]);
                          $replies = $stmtReplies->fetchAll();
                          foreach ($replies as $reply):
                        ?>
                          <div class="response" style="position:relative;padding:8px;border-bottom:1px solid #ddd;">
                            <strong><?= htmlspecialchars($reply['reply_username']); ?> - <?= formatDate($reply['created_at']); ?></strong>
                            <p><?= nl2br(htmlspecialchars($reply['content'])); ?></p>

                            <?php if ($reply['user_id'] == $_SESSION['user_id']): ?>
                            <div class="reply-options" style="position:absolute;top:5px;right:5px;">
                              <button class="options-btn" aria-label="Opções do comentário">
                                <i class="fas fa-ellipsis-v"></i>
                              </button>
                              <div class="options-menu">
                                <button
                                  class="btn btn-sm btn-outline-primary open-edit"
                                  data-type="reply"
                                  data-id="<?= $reply['id']; ?>"
                                  data-content="<?= htmlspecialchars($reply['content'], ENT_QUOTES); ?>"
                                  data-tag=""
                                >Editar</button>

                                <button
                                  class="btn btn-sm btn-outline-danger open-delete"
                                  data-type="reply"
                                  data-id="<?= $reply['id']; ?>"
                                >Borrar</button>
                              </div>
                            </div>
                            <?php endif; ?>
                          </div>
                        <?php endforeach; ?>
                    </div>

                    <form action="submit_reply.php" method="POST" style="margin-top:10px;">
                      <textarea name="content" placeholder="Responder à publicación..." required></textarea><br>
                      <input type="hidden" name="post_id" value="<?= $post['id']; ?>">
                      <button type="submit" class="btn btn-sm btn-primary">Responder</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>

        <div id="post-details"></div>

        <div class="header-container">
            <h2 class="PR"><strong>Publicaciones recientes </strong><span id="globe">🌎</span></h2>
        </div>

        <?php foreach ($recentPosts as $post): ?>
            <div class="post" id="post-<?= $post['id']; ?>">
                <div class="post-content">
                    <div class="post-header" style="position:relative;">
                        <div class="post-form-header">
                    <div class="avatar-circle">
    <?php if (!empty($post['profile_image'])): ?>
        <img src="uploads/profiles/<?= htmlspecialchars($post['profile_image']); ?>" alt="Avatar" class="profile-image">
    <?php elseif (!empty($post['username'])): ?>
        <span><?= strtoupper(substr($post['username'], 0, 1)); ?></span>
    <?php else: ?>
        <span>?</span>
    <?php endif; ?>
</div>
</div>


                        <h3><?= htmlspecialchars($post['username']); ?></h3>
                        <h6><?= formatDate($post['created_at']); ?></h6>

                        <?php if ($post['user_id'] == $_SESSION['user_id']): ?>
                        <div class="post-options">
                            <button class="options-btn" aria-label="Opções do post">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <div class="options-menu">
                                <button
                                    class="btn btn-sm btn-outline-primary open-edit"
                                    data-type="post"
                                    data-id="<?= $post['id']; ?>"
                                    data-content="<?= htmlspecialchars($post['content'], ENT_QUOTES); ?>"
                                    data-tag="<?= isset($post['tag_id']) ? (int)$post['tag_id'] : ''; ?>"
                                >Editar</button>

                                <button
                                    class="btn btn-sm btn-outline-danger open-delete"
                                    data-type="post"
                                    data-id="<?= $post['id']; ?>"
                                >Borrar</button>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <p><?= nl2br(htmlspecialchars($post['content'])); ?></p>

                    <?php if (!empty($post['image_path'])): ?>
                    <div class="post-image-container">
                        <img src="uploads/<?= htmlspecialchars($post['image_path']); ?>" alt="Imagem da publicação" class="post-image">
                    </div>
                    <?php endif; ?>
                </div>

                <?php
                  // Tags do post
                  $stmtTagsPost = $pdo->prepare($queryPostTags);
                  $stmtTagsPost->execute([$post['id']]);
                  $tagsForPost = $stmtTagsPost->fetchAll();
                  if ($tagsForPost):
                ?>
                  <div class="tags">
                    <?php foreach ($tagsForPost as $tag): ?>
                      <div class="tag-box"><?= htmlspecialchars($tag['name']); ?></div>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>

                <div class="post-actions" id="like-section-<?= $post['id']; ?>">
                        <?php
                        // Likes
                        $stmtLikes = $pdo->prepare($queryLikes);
                        $stmtLikes->execute([$post['id']]);
                        $likesCount = (int)$stmtLikes->fetchColumn();

                        $stmtUserLike = $pdo->prepare($queryUserLike);
                        $stmtUserLike->execute([$post['id'], $_SESSION['user_id']]);
                        $userHasLiked = (bool)$stmtUserLike->fetchColumn();
                        ?>

                        <?php if ($userHasLiked): ?>
                        <form action="unlike_post.php" method="POST" class="like-form" style="display:inline;">
                            <input type="hidden" name="post_id" value="<?= $post['id']; ?>">
                            <button type="submit" class="action-btn like-btn">
                            <i class="fas fa-heart" style="color:#162e44;"></i>
                            <span><?= $likesCount; ?></span>
                            </button>
                        </form>
                        <?php else: ?>
                        <form action="like_post.php" method="POST" class="like-form" style="display:inline;">
                            <input type="hidden" name="post_id" value="<?= $post['id']; ?>">
                            <button type="submit" class="action-btn like-btn">
                            <i class="far fa-heart"></i>
                            <span><?= $likesCount; ?></span>
                            </button>
                        </form>
                        <?php endif; ?>

                        <button class="action-btn comment-btn" data-id="<?= $post['id']; ?>">
                        <i class="far fa-comment-alt"></i>
                        <span>Comentario</span>
                        </button>
                    </div>

                <div class="comments-section" id="comments-<?= $post['id']; ?>" style="display:none;margin-top:10px;">
                    <div class="responses">
                        <?php
                          $stmtReplies = $pdo->prepare($queryReplies);
                          $stmtReplies->execute([$post['id']]);
                          $replies = $stmtReplies->fetchAll();
                          foreach ($replies as $reply):
                        ?>
                          <div class="response" style="position:relative;padding:8px;border-bottom:1px solid #ddd;">
                            <strong><?= htmlspecialchars($reply['reply_username']); ?> - <?= formatDate($reply['created_at']); ?></strong>
                            <p><?= nl2br(htmlspecialchars($reply['content'])); ?></p>

                            <?php if ($reply['user_id'] == $_SESSION['user_id']): ?>
                            <div class="reply-options" style="position:absolute;top:5px;right:5px;">
                              <button class="options-btn" aria-label="Opções do comentário">
                                <i class="fas fa-ellipsis-v"></i>
                              </button>
                              <div class="options-menu">
                                <button
                                  class="btn btn-sm btn-outline-primary open-edit"
                                  data-type="reply"
                                  data-id="<?= $reply['id']; ?>"
                                  data-content="<?= htmlspecialchars($reply['content'], ENT_QUOTES); ?>"
                                  data-tag=""
                                >Editar</button>

                                <button
                                  class="btn btn-sm btn-outline-danger open-delete"
                                  data-type="reply"
                                  data-id="<?= $reply['id']; ?>"
                                >Borrar</button>
                              </div>
                            </div>
                            <?php endif; ?>
                          </div>
                        <?php endforeach; ?>
                    </div>

                    <form action="submit_reply.php" method="POST" style="margin-top:10px;">
                      <textarea name="content" placeholder="Responder a la publicación..." required></textarea><br>
                      <input type="hidden" name="post_id" value="<?= $post['id']; ?>">
                      <button type="submit" class="btn btn-sm btn-primary">Responder</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- Paginação -->
<div class="pagination-container">
    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="?page=1" class="page-link">&laquo;&laquo;</a>
            <a href="?page=<?= $page - 1; ?>" class="page-link">&laquo;</a>
        <?php endif; ?>

        <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
            <?php if ($i == $page): ?>
                <a href="?page=<?= $i; ?>" class="page-link active"><?= $i; ?></a>
            <?php else: ?>
                <a href="?page=<?= $i; ?>" class="page-link"><?= $i; ?></a>
            <?php endif; ?>
        <?php endfor; ?>

        <?php if ($page < $totalPages): ?>
            <a href="?page=<?= $page + 1; ?>" class="page-link">&raquo;</a>
            <a href="?page=<?= $totalPages; ?>" class="page-link">&raquo;&raquo;</a>
        <?php endif; ?>
    </div>
</div>
</div> <!-- Fim do container -->

    <div id="editPopup" class="popup-container">
    <div class="popup-content">
        <form id="edit-popup-form" method="POST">
            <div class="popup-header">
                <h5><i class="fas fa-edit me-2"></i> Editar</h5>
                <button type="button" class="close-popup-btn">&times;</button>
            </div>
            <div class="popup-body">
                <div class="mb-3">
                    <label for="edit-popup-content" class="form-label">contenido</label>
                    <textarea name="content" id="edit-popup-content" class="form-control" placeholder="Alterar contenido..." rows="4" required></textarea>
                </div>
                <div class="mb-3" id="edit-tags-row">
                    <label for="edit-tags" class="form-label">Categoría</label>
                    <select name="tag_id" id="edit-tags" class="form-select" style="width: 190px;">
                    <option value="">Categoría</option>
                    <?php foreach ($tags as $tag): ?>
                        <?php if (in_array($tag['id'], [1, 2, 3])): // só mostra Hogar, Empreabilidad e Consejos ?>
                            <option value="<?= $tag['id']; ?>"
                                <?= (isset($post['tag_id']) && $post['tag_id'] == $tag['id']) ? 'selected' : '' ?>>
                                <?= $tag['name']; ?>
                            </option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>
                </div>
                <input type="hidden" id="edit-type" name="type">
                <input type="hidden" id="edit-id" name="id">
            </div>
            <div class="popup-footer">
                <button type="button" class="btn btn-cancel close-popup-btn">Cancelar</button>
                <button type="submit" class="btn btn-primary btn-confirm">Guardar cambios</button>
            </div>
        </form>
    </div>
</div>


    <div id="deletePopup" class="popup-container">
    <div class="popup-content">
        <form id="delete-popup-form" method="POST">
    <div class="popup-header">
        <h5><i class="fas fa-exclamation-triangle me-2"></i> Confirmar Exclusão</h5>
        <button type="button" class="close-popup-btn">&times;</button>
    </div>
    <div class="popup-body">
        <p>Tem certeza que deseja deletar? Esta ação não pode ser desfeita.</p>
        <input type="hidden" id="delete-id" name="id">
        <input type="hidden" id="delete-type" name="type">
    </div>
    <div class="popup-footer">
        <button type="button" class="btn btn-cancel close-popup-btn">Cancelar</button>
        <button type="submit" class="btn btn-danger btn-confirm">Deletar</button>
    </div>
</form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>

    <script>
        // Preview da imagem
        const imageUpload = document.getElementById('image-upload');
        const previewContainer = document.getElementById('preview-container');
        const preview = document.getElementById('preview');
        const removePreviewBtn = document.getElementById('remove-preview');

        if (imageUpload) {
            imageUpload.addEventListener('change', function (event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        preview.src = e.target.result;
                        previewContainer.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        if (removePreviewBtn) {
            removePreviewBtn.addEventListener('click', function () {
                preview.src = '';
                previewContainer.style.display = 'none';
                imageUpload.value = '';
            });
        }

        // Abrir/fechar menus "..."
        document.querySelectorAll('.options-btn').forEach(button => {
            button.addEventListener('click', (e) => {
                e.stopPropagation();
                const menu = button.nextElementSibling;
                document.querySelectorAll('.options-menu').forEach(m => {
                    if (m !== menu) m.style.display = 'none';
                });
                menu.style.display = (menu.style.display === 'flex') ? 'none' : 'flex';
            });
        });

        // Fechar menus ao clicar fora
        document.addEventListener('click', () => {
            document.querySelectorAll('.options-menu').forEach(menu => {
                menu.style.display = 'none';
            });
        });

        // Alternar exibição de comentários
        document.querySelectorAll('.comment-btn').forEach(button => {
            button.addEventListener('click', () => {
                const postId = button.getAttribute('data-id');
                const commentsSection = document.getElementById('comments-' + postId);
                if (!commentsSection) return;
                commentsSection.style.display =
                    (commentsSection.style.display === 'none' || commentsSection.style.display === '')
                    ? 'block' : 'none';
            });
        });

        // Função para abrir o pop-up
    function openPopup(popupId) {
        const popup = document.getElementById(popupId);
        popup.classList.add('show');
    }

    // FUNÇÕES DE ABRIR/CHECAR POPUP
function openPopup(popupId) {
    const popup = document.getElementById(popupId);
    if (popup) popup.classList.add('show');
}

function closePopup(popupId) {
    const popup = document.getElementById(popupId);
    if (popup) popup.classList.remove('show');
}

// FECHAR POPUP
document.querySelectorAll('.close-popup-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        closePopup('editPopup');
    });
});

// ABRIR POPUP DE EDIÇÃO
document.querySelectorAll('.open-edit').forEach(button => {
    button.addEventListener('click', () => {
        const id = button.getAttribute('data-id');
        const type = button.getAttribute('data-type');
        const content = button.getAttribute('data-content') || '';
        const tagId = button.getAttribute('data-tag') || '';

        const form = document.getElementById('edit-popup-form');
        const contentField = document.getElementById('edit-popup-content');
        const typeField = document.getElementById('edit-type');
        const idField = document.getElementById('edit-id');
        const tagsRow = document.getElementById('edit-tags-row');
        const tagsSel = document.getElementById('edit-tags');

        contentField.value = content;
        typeField.value = type;
        idField.value = id;

        if(type === 'post'){
            tagsRow.style.display = 'block';
            if(tagId) tagsSel.value = tagId;
            form.action = 'edit_post.php';
        } else {
            tagsRow.style.display = 'none';
            form.action = 'edit_reply.php';
        }

        openPopup('editPopup');
    });
});

// AJAX DO FORM
const editForm = document.getElementById('edit-popup-form');
editForm.addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(editForm);

    fetch(editForm.action, {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        if(data.success){
            location.reload();
        }
    })
    .catch(err => console.error('Erro no AJAX:', err));
});

// FECHAR POPUP CLICANDO FORA
document.querySelectorAll('.popup-container').forEach(container => {
    container.addEventListener('click', (e) => {
        if(e.target === container) closePopup(container.id);
    });
});


// Pop-up de exclusão
document.querySelectorAll('.open-delete').forEach(button => {
    button.addEventListener('click', () => {
        const id = button.getAttribute('data-id');
        const type = button.getAttribute('data-type');

        const form = document.getElementById('delete-popup-form');
        const inputId = document.getElementById('delete-id');
        const inputType = document.getElementById('delete-type');

        // Configura o action e os campos ocultos
        form.action = (type === 'post') ? 'delete_post.php' : 'delete_reply.php';
        inputId.value = id;
        inputType.value = type;

        openPopup('deletePopup');
    });
});

        // Fechar pop-ups ao clicar no botão de fechar ou cancelar
        document.querySelectorAll('.close-popup-btn').forEach(button => {
            button.addEventListener('click', () => {
                closePopup('editPopup');
                closePopup('deletePopup');
            });
        });

        // Fechar pop-ups ao clicar fora (no fundo)
        document.querySelectorAll('.popup-container').forEach(container => {
            container.addEventListener('click', (e) => {
                if (e.target === container) {
                    closePopup('editPopup');
                    closePopup('deletePopup');
                }
            });
        });
        
        // AJAX para likes (versão robusta)
document.addEventListener('submit', function(e) {
    // Verifica se o formulário submetido tem a classe 'like-form'
    if (e.target && e.target.classList.contains('like-form')) {
        e.preventDefault(); // Previne o recarregamento da página

        const form = e.target;
        const formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('A resposta do servidor não foi OK.');
            }
            return response.json();
        })
        .then(data => {
            if (data.success && data.newHtml) {
                // A mágica acontece aqui:
                // Substitui o formulário antigo (like/unlike) pelo novo HTML
                // que o PHP enviou.
                form.outerHTML = data.newHtml;
            } else {
                alert(data.message || 'Ocorreu um erro ao processar sua solicitação.');
            }
        })
        .catch(error => {
            console.error('Erro na requisição AJAX:', error);
            alert('Não foi possível completar a ação. Verifique sua conexão.');
        });
    }
});

        
    </script>
    <?php include 'includes/footer.php'; ?>
    <script src="js/particulas.js"></script>
</body>
</html>