
<?php
include('includes/post_functions.php'); // Inclui o arquivo PHP para usar suas funções



// Página atual
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// Verificando a página mínima e máxima
if ($page < 1) $page = 1;
if ($page > $totalPages) $page = $totalPages;

// Calculando o limite de posts para a consulta
$offset = ($page - 1) * $postsPerPage;

// Definindo os limites de exibição de páginas (mostrando no máximo 3 páginas por vez)
$maxLinks = 3;
$startPage = max(1, $page - floor($maxLinks / 2)); // página inicial do bloco de links
$endPage = min($totalPages, $startPage + $maxLinks - 1); // página final do bloco de links
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <title>Fórum</title>
    <link rel="stylesheet" href="css/style.css">

</head>

<body style="overflow-x: hidden;">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
        integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy"
        crossorigin="anonymous"></script>

        <?php include 'includes/navbar.php'; ?>

    <!-- Carrossel -->
    <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active"
                aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1"
                aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2"
                aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="img/login.jpg" class="d-block w-100" alt="...">
                <div class="carousel-caption d-none d-md-block">
                    <h5>First slide label</h5>
                    <p>Some representative placeholder content for the first slide.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="img/login.jpg" class="d-block w-100" alt="...">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Second slide label</h5>
                    <p>Some representative placeholder content for the second slide.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="img/login.jpg" class="d-block w-100" alt="...">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Third slide label</h5>
                    <p>Some representative placeholder content for the third slide.</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions"
            data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>


    <div class="container">

        <h1>Fórum <br> Bem-vindo, <?= isset($_SESSION['username']) ? $_SESSION['username'] : 'Usuário'; ?>!</h1>


        <h2 class="PL animated-text-hot">Top 3 publicaciones con más Likes</h2>

        <?php foreach ($topPosts as $post): ?>
            <div class="post" id="post-<?= $post['id']; ?>"> <!-- ID único para cada post -->
                <div class="post-content">
                    <div class="post-header">
                        <!-- Título agora com a classe "clickable-post" -->
                        <h3 class="clickable-post" data-id="<?= $post['id']; ?>"><?= $post['username']; ?></h3>
                        <h6> - <?= $post['created_at']; ?></h6>
                    </div>
                    <p><?= $post['content']; ?></p>
                </div>

                <?php
                $tagsForPost = [];
                $queryPostTags = "SELECT name FROM tags WHERE id = 3";
                $stmtTagsPost = $pdo->prepare($queryPostTags);
                $stmtTagsPost->execute();
                $tagsForPost = $stmtTagsPost->fetchAll();

                if ($tagsForPost): ?>
                    <div class="tags">
                        <?php foreach ($tagsForPost as $tag): ?>
                            <div class="tag-box"><?= $tag['name']; ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="like-button">
                    <?php
                    // Verifica se o usuário já curtiu o post
                    $stmtLikes = $pdo->prepare($queryLikes);
                    $stmtLikes->execute([$post['id']]);
                    $likesCount = $stmtLikes->fetchColumn();

                    $stmtUserLike = $pdo->prepare($queryUserLike);
                    $stmtUserLike->execute([$post['id'], $_SESSION['user_id']]);
                    $userHasLiked = $stmtUserLike->fetchColumn();

                    // Verifica se o usuário atual é o autor do post
                    $isPostOwner = $post['user_id'] == $_SESSION['user_id'];
                    ?>

                    <div class="like-section">
                        <?php if ($userHasLiked): ?>
                            <span span class="likes-gusta">Me gusta</span>
                        <?php elseif (!$isPostOwner): // Permite curtir apenas se não for o autor 
                        ?>
                            <form action="like_post.php" method="POST">
                                <input type="hidden" name="post_id" value="<?= $post['id']; ?>">
                                <button class="likes-post"> like </button>
                            </form>
                        <?php endif; ?>
                    </div>

                    <div class="likes-count-section">
                        <span class="likes-count"><?= $likesCount; ?> Likes</span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <div id="post-details">
            <!-- O conteúdo do post será carregado aqui via AJAX -->
        </div>

        <div class="header-container">
            <h2 class="PR"><strong>Publicar una Publicacion </strong><span id="book">📖</span></h2>
        </div>

        <!--Formulario de Postagem-->
        <div class="post">
            <form action="submit_post.php" method="POST">
                <textarea name="content" placeholder="Escreva seu post..." required></textarea><br>
                <select name="tag_id" id="tags" required>
                    <option value="" disabled selected>Elige una etiqueta...</option>
                    <?php foreach ($tags as $tag): ?>
                        <option value="<?= $tag['id']; ?>"><?= htmlspecialchars($tag['name']); ?></option>
                    <?php endforeach; ?>
                </select>
                <br><br>
                <button type="submit">Enviar Publicación</button>
            </form>
        </div>


        <div class="header-container">
            <h2 class="PR"><strong>Publicaciones recientes </strong><span id="globe">🌎</span></h2>
        </div>


        <?php foreach ($recentPosts as $post): ?>

            <div class="post" id="post-<?= $post['id']; ?>"> <!-- ID único para cada post -->
                <div class="post-content">
                    <div class="post-header">
                        <h3><?= $post['username']; ?></strong>
                        <h6> - <?= $post['created_at']; ?></h6>
                    </div>
                    <p><?= $post['content']; ?></p>
                </div>

                <!-- Exibindo as tags associadas ao post -->
                <?php
                // Recupera as tags associadas ao post
                $tagsForPost = [];
                $queryPostTags = "SELECT name FROM tags WHERE id IN (SELECT tag_id FROM post_tags WHERE post_id = ?)";
                $stmtTagsPost = $pdo->prepare($queryPostTags);
                $stmtTagsPost->execute([$post['id']]);
                $tagsForPost = $stmtTagsPost->fetchAll();

                if ($tagsForPost): ?>
                    <div class="tags">
                        <?php foreach ($tagsForPost as $tag): ?>
                            <div class="tag-box"><?= $tag['name']; ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="like-button">
                    <?php
                    // Verifica se o usuário já curtiu o post
                    $stmtLikes = $pdo->prepare($queryLikes);
                    $stmtLikes->execute([$post['id']]);
                    $likesCount = $stmtLikes->fetchColumn();

                    $stmtUserLike = $pdo->prepare($queryUserLike);
                    $stmtUserLike->execute([$post['id'], $_SESSION['user_id']]);
                    $userHasLiked = $stmtUserLike->fetchColumn();

                    // Verifica se o usuário atual é o autor do post
                    $isPostOwner = $post['user_id'] == $_SESSION['user_id'];
                    ?>

                    <div class="like-section">
                        <?php if ($userHasLiked): ?>
                            <span span class="likes-gusta">Me gusta</span>
                        <?php elseif (!$isPostOwner): // Permite curtir apenas se não for o autor 
                        ?>
                            <form action="like_post.php" method="POST">
                                <input type="hidden" name="post_id" value="<?= $post['id']; ?>">
                                <button class="likes-post"> like </button>
                            </form>
                        <?php endif; ?>
                    </div>

                    <div class="likes-count-section">
                        <span class="likes-count"><?= $likesCount; ?> Likes</span>
                    </div>
                </div>

                <!-- Exibe botões de editar e excluir se for o criador do post -->
                <?php if ($post['user_id'] == $_SESSION['user_id']): ?>
                    <div class="actions">
                        <button class="button open-modal" data-id="<?= $post['id']; ?>" data-type="edit_post">Editar</button> |
                        <button class="open-modal" data-id="<?= $post['id']; ?>" data-type="delete_post">Borrar</button>
                    </div>
                <?php endif; ?>

                <!-- Exibe as respostas abaixo do post -->
                <div class="responses">
                    <?php
                    // Recupera as respostas para este post
                    $stmtReplies = $pdo->prepare($queryReplies);
                    $stmtReplies->execute([$post['id']]);
                    $replies = $stmtReplies->fetchAll();

                    foreach ($replies as $reply): ?>
                        <div class="response">
                            <strong><?= $reply['reply_username']; ?> | </strong> 
                            <?= $reply['created_at']; ?>
                            <p><?= $reply['content']; ?></p>

                            <!-- Exibe botões de editar e excluir se for o criador da resposta -->
                            <?php if ($reply['user_id'] == $_SESSION['user_id']): ?>
                                <div class="actions">
                                    <button class="open-modal" data-id="<?= $reply['id']; ?>"
                                        data-type="edit_reply">Editar</button>
                                    |
                                    <button class="open-modal" data-id="<?= $reply['id']; ?>"
                                        data-type="delete_reply">Borrar</button>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Formulário para responder ao post -->
                <form action="submit_reply.php" method="POST">
                    <textarea name="content" placeholder="Responda ao post..." required></textarea><br>
                    <input type="hidden" name="post_id" value="<?= $post['id']; ?>">
                    <button type="submit">Respuesta</button>
                </form>
            </div>


        <?php endforeach; ?>

        <div class="pagination">
            <?php if ($page > 1): ?>
                <!-- Setas de navegação para a página anterior -->
                <a href="?page=1" class="page-link">&laquo;&laquo;</a>
                <a href="?page=<?php echo $page - 1; ?>" class="page-link">&laquo;</a>
            <?php endif; ?>

            <?php
            // Exibe os links das páginas no intervalo determinado
            for ($i = $startPage; $i <= $endPage; $i++):
                if ($i == $page):
                    // A página atual recebe uma classe especial para destacá-la
                    echo "<a href='?page=$i' class='page-link active'>$i</a>";
                else:
                    echo "<a href='?page=$i' class='page-link'>$i</a>";
                endif;
            endfor;
            ?>

            <?php if ($page < $totalPages): ?>
                <!-- Setas de navegação para a próxima página -->
                <a href="?page=<?php echo $page + 1; ?>" class="page-link">&raquo;</a>
                <a href="?page=<?php echo $totalPages; ?>" class="page-link">&raquo;&raquo;</a>
            <?php endif; ?>
        </div>
        </div>


        <!-- Modal de Edição -->
<div id="edit-modal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2 id="edit-modal-title">Editar Post</h2>
        <form id="edit-modal-form" method="POST">
            <textarea name="content" id="edit-modal-content" placeholder="Alterar contenido..." required></textarea><br>

            <!-- Campo para escolher uma etiqueta -->
            <label for="edit-modal-tag">Escolha uma tag:</label>
            <select name="tag_id" id="edit-modal-tag" required>
                <option value="">Escolha uma tag...</option>
                <?php foreach ($tags as $tag): ?>
                    <option value="<?= $tag['id']; ?>" <?= (isset($post['tag_id']) && $post['tag_id'] == $tag['id']) ? 'selected' : ''; ?>>
                        <?= $tag['name']; ?>
                    </option>
                <?php endforeach; ?>
            </select><br>

            <button type="submit" id="edit-modal-action">Guardar cambios</button>
        </form>
    </div>
</div>

<!-- Modal de Exclusão -->
<div id="delete-modal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2 id="delete-modal-title">Borrar Post/Resposta</h2>
        <p>Tem certeza que deseja borrar? Esta ação não pode ser desfeita.</p>
        <form id="delete-modal-form" method="POST">
            <button type="submit" id="delete-modal-action">Borrar</button>
        </form>
    </div>
</div>

    </div>
    <?php include 'includes/footer.php'; ?>
    <script src="js/script.js"></script>
</body>
</html>