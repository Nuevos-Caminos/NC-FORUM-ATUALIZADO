<?php

require_once('includes/check_admin.php'); // Verifica se o usuário é admin

include('includes/post_functions.php'); // Inclui o arquivo PHP para usar suas funções

// Verificar se há uma consulta de pesquisa
if (isset($_GET['q'])) {
    $query = $_GET['q'];

    // Prepara a consulta SQL para buscar posts que contenham a string de pesquisa
    $sql = "SELECT * FROM posts WHERE content LIKE ? ORDER BY created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $searchQuery);
    $searchQuery = "%" . $query . "%";
    $stmt->execute();
    $result = $stmt->get_result();

    // Exibir os resultados da pesquisa
    if ($result->num_rows > 0) {
        while ($post = $result->fetch_assoc()) {
            echo '
                <div class="post">
                    <div class="post-content">
                        <div class="post-header">
                            <h3>' . htmlspecialchars($post['username']) . '</h3>
                            <h6> - ' . htmlspecialchars($post['created_at']) . '</h6>
                        </div>
                        <p>' . htmlspecialchars($post['content']) . '</p>
                    </div>
                </div>
            ';
        }
    } else {
        echo '<p>Nenhum post encontrado.</p>';
    }
}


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
    <title>Foro - Admin</title>
    <link rel="stylesheet" href="css/Forum.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/admin.css">

    <style>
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

<body>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
        integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy"
        crossorigin="anonymous"></script>

    <!-- Navbar -->
    <?php include 'includes/navbar.php'; ?>
    <br><br><br><br>

    <div class="admin-container">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <h3>⚙️ Admin</h3>
        </div>
        <nav class="sidebar-nav">
            <ul>
                <li><a href="#posts" class="active"><i class="fas fa-newspaper"></i> Publicaciones</a></li>
                <li><a href="#tags"><i class="fas fa-tags"></i> Etiquetas</a></li>
                <li><a href="#stats"><i class="fas fa-chart-bar"></i> Estadísticas</a></li>
                <li><a href="adminFeedback.php"><i class="fas fa-chart-bar"></i> Feedbacks</a></li>
            </ul>
        </nav>
    </aside>

    <!-- Conteúdo principal -->
    <main class="admin-main">
        <!-- Dashboard cards -->
        <section id="stats" class="admin-section dashboard-cards">
            <div class="card">
                <h3>Total Posts</h3>
                <p><?= $totalPosts; ?></p>
            </div>
            <div class="card">
                <h3>Usuarios</h3>
                <p><?= count($tags); ?></p>
            </div>
            <div class="card">
                <h3>Likes</h3>
                <p>🔥 <?= array_sum(array_map(fn($p) => $p['likes_count'] ?? 0, $recentPosts)); ?></p>
            </div>
        </section>

        <!-- Posts -->
        <section id="posts" class="admin-section post-management">
            <div class="header-container">
                <h2 class="PR">Publicaciones</h2>
            </div>

            <!-- Caixa de busca -->
            <div class="post-search">
                <input type="text" id="search-input" placeholder="Buscar publicaciones...">
                <button><i class="fas fa-search"></i></button>
            </div>
            <div id="search-results"></div>

            <?php foreach ($recentPosts as $post): ?>
                <div class="post">
                    <div class="post-header">
                        <div class="avatar-circle">
                            <?php if (!empty($post['profile_image'])): ?>
                                <img src="uploads/profiles/<?= htmlspecialchars($post['profile_image']); ?>" alt="Avatar">
                            <?php else: ?>
                                <span><?= strtoupper(substr($post['username'], 0, 1)); ?></span>
                            <?php endif; ?>
                        </div>
                        <div>
                            <h3><?= htmlspecialchars($post['username']); ?></h3>
                            <h6><?= formatDate($post['created_at']); ?></h6>
                        </div>
                    </div>
                    <p><?= nl2br(htmlspecialchars($post['content'])); ?></p>
        <?php if (!empty($post['image_path'])): ?>
            <div class="post-image-container">
                <img src="uploads/<?= htmlspecialchars($post['image_path']); ?>" alt="Imagem da publicação" class="post-image">
            </div>
        <?php endif; ?>

                    <form action="admin.php" method="POST" class="form-item">
                        <input type="hidden" name="post_id" value="<?= $post['id']; ?>">
                        <textarea name="content" rows="3" placeholder="Editar contenido"><?= $post['content']; ?></textarea>
                        <div class="d-flex gap-2 mt-2">
                            <button type="submit" name="edit_post" class="btn btn-primary btn-sm">💾 Guardar</button>
                            <button type="submit" name="delete_post" class="btn btn-danger btn-sm">🗑️ Borrar</button>
                        </div>
                    </form>
                </div>
            <?php endforeach; ?>
            <!-- Paginação -->
        <div class="pagination mt-4">
            <?php if ($page > 1): ?>
                <a href="?page=1" class="page-link">&laquo;&laquo;</a>
                <a href="?page=<?= $page - 1; ?>" class="page-link">&laquo;</a>
            <?php endif; ?>

            <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                <a href="?page=<?= $i; ?>" class="page-link <?= $i == $page ? 'active' : ''; ?>"><?= $i; ?></a>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page + 1; ?>" class="page-link">&raquo;</a>
                <a href="?page=<?= $totalPages; ?>" class="page-link">&raquo;&raquo;</a>
            <?php endif; ?>
        </div>
        </section>
        

        <!-- Modal de Tags -->
        <section id="tags" class="admin-section">
            <h2>Gestionar Etiquetas</h2>
            <?php foreach ($tags as $tag): ?>
                <div class="tag p-3 border rounded mb-2 shadow-sm">
                    <p><strong>#<?= $tag['id']; ?></strong> - <?= htmlspecialchars($tag['name']); ?></p>
                    <form action="admin.php" method="POST" class="d-flex gap-2">
                        <input type="hidden" name="tag_id" value="<?= $tag['id']; ?>">
                        <input type="text" name="tag_name" value="<?= $tag['name']; ?>" class="form-control">
                        <button type="submit" name="edit_tag" class="btn btn-success btn-sm">Actualizar</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </section>
    </main>
</div>


    <script>
        // Função para abrir a modal
        function openModal() {
            document.getElementById('tagsModal').style.display = 'flex';
        }

        // Função para fechar a modal
        function closeModal() {
            document.getElementById('tagsModal').style.display = 'none';
            document.body.style.overflow = 'auto'; // Reabilita rolagem na página
        }

        // Fechar a modal quando clicar fora dela
        window.onclick = function(event) {
            if (event.target === document.getElementById('tagsModal')) {
                closeModal();
            }
        };

        document.getElementById('search-input').addEventListener('input', function() {
            const query = this.value.trim(); // Remover espaços extras

            if (query.length > 0) {
                // Criar requisição AJAX
                const xhr = new XMLHttpRequest();
                xhr.open('GET', 'search_posts.php?q=' + encodeURIComponent(query), true);
                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        // Exibir os resultados da pesquisa
                        document.getElementById('search-results').innerHTML = xhr.responseText;
                    }
                };
                xhr.send();
            } else {
                // Limpar os resultados caso o campo de pesquisa esteja vazio
                document.getElementById('search-results').innerHTML = '';
            }
        });


        // Seleciona todos os elementos com a classe '.post'
        const posts = document.querySelectorAll('.post');

        // Função de callback que será executada quando o post estiver visível na tela
        const handleIntersection = (entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    // Adiciona a classe 'visible' quando o post entra na área visível
                    entry.target.classList.add('visible');
                    // Para de observar o post após ele se tornar visível
                    observer.unobserve(entry.target);
                }
            });
        };

        // Cria o observador
        const observer = new IntersectionObserver(handleIntersection, {
            threshold: 0.2, // Quando 20% do post estiver visível, a animação será ativada
        });

        // Começa a observar todos os posts
        posts.forEach(post => observer.observe(post));
    </script>

    <?php include 'includes/footer.php'; ?>
    <?php include 'js/script.php'; ?>

</body>

</html>