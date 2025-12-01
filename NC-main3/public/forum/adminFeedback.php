<?php

require_once('includes/check_admin.php'); 

// 1. Incluir el archivo de CONEXIÓN a la base de datos (Ejemplo):
// ESTE ARCHIVO DEBE DEFINIR LA VARIABLE $conn (Objeto MySQLi)
include('db.php'); 

// 2. Incluir la lógica de gestión de feedbacks:
include('includes/feedback_functions.php'); 
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración | Feedbacks</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/adminUser.css"> <!-- Reutiliza o estilo principal -->
    <link rel="stylesheet" href="css/adminFeedback.css"> <!-- Estilo específico para feedbacks -->
</head>


<body class="admin-body">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        xintegrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
        xintegrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy"
        crossorigin="anonymous"></script>

    <?php include 'includes/navbar.php'; ?>

    <!-- Contenedor principal para la gestión de feedbacks -->
    <div class="container admin-container my-5 p-4 p-md-5"> 
        <h1 class="text-center mb-5 admin-title">Gestión de Feedbacks <i class="fas fa-comment-dots ms-2"></i></h1>
        
        <?php if (isset($_GET['success']) && $_GET['success'] === 'deleted') { ?>
            <div class="alert alert-success text-center mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i> ¡Feedback eliminado con éxito!
            </div>
        <?php } ?>
        
        <?php if (isset($_GET['error']) && $_GET['error'] === 'delete_failed') { ?>
            <div class="alert alert-danger text-center mb-4" role="alert">
                <i class="fas fa-times-circle me-2"></i> Error al eliminar el feedback.
            </div>
        <?php } ?>


        <!-- A variável $totalFeedbacks agora deve estar definida (pode ser 0) -->
        <h3 class="mb-3 results-heading">Feedbacks Recibidos (<?php echo $totalFeedbacks; ?>)</h3>

        <?php if (!empty($feedbacks)) { ?>
            <!-- Lista de Feedbacks em Cards -->
            <div class="feedbacks-list-card shadow-lg border-0">
                <div class="card-body p-4">
                    <?php foreach ($feedbacks as $feedback) { ?>
                        <?php 
                            // Garante que o nome seja 'Anónimo' se estiver vazio ou nulo
                            $displayName = !empty($feedback['user_display_name']) ? htmlspecialchars($feedback['user_display_name']) : 'Anónimo'; 
                        ?>
                        <div class="feedback-item p-3 mb-3 rounded shadow-sm">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5 class="feedback-title">
                                        <i class="fas fa-user me-2"></i> 
                                        <!-- Usa o novo nome de exibição -->
                                        <?php echo $displayName; ?>
                                    </h5>
                                    <p class="feedback-date mb-1">
                                        <i class="fas fa-clock me-1"></i> 
                                        <?php echo htmlspecialchars($feedback['created_at']); ?>
                                    </p>
                                </div>
                                <!-- O formulário DEVE apontar para o feedback_functions.php para lidar com a exclusão ANTES de carregar a página -->
                                <form method="POST" action="includes/feedback_functions.php" class="d-inline">
                                    <input type="hidden" name="delete_feedback_id" value="<?php echo $feedback['id']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm delete-feedback-btn" 
                                        onclick="return confirm('¡ATENCIÓN! ¿Estás seguro de que deseas ELIMINAR el feedback ID: <?php echo htmlspecialchars($feedback['id']); ?>?')">
                                        <i class="fas fa-trash-alt"></i> Eliminar
                                    </button>
                                </form>
                            </div>
                            <p class="feedback-content mt-2 mb-0">
                                <?php echo nl2br(htmlspecialchars($feedback['feedback_text'])); ?>
                            </p>
                        </div>
                    <?php } ?>
                </div>
            </div>
            
            <!-- Paginación -->
            <nav aria-label="Navegación de páginas">
                <ul class="pagination justify-content-center mt-4">
                    <?php 
                    // Os feedbacks não têm pesquisa, então a navegação é simples
                    
                    if ($page > 1): ?>
                        <li class="page-item">
                            <a href="?page=1" class="page-link" aria-label="Primera">
                                <span aria-hidden="true">&laquo;&laquo;</span>
                            </a>
                        </li>
                        <li class="page-item">
                            <a href="?page=<?php echo $page - 1; ?>" class="page-link" aria-label="Anterior">
                                <span aria-hidden="true">&laquo;</span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php
                    // Lógica de paginación
                    $maxLinks = 5;
                    $startPage = max(1, $page - floor($maxLinks / 2));
                    $endPage = min($totalPages, $startPage + $maxLinks - 1);

                    if ($endPage - $startPage + 1 < $maxLinks && $startPage > 1) {
                        $startPage = max(1, $endPage - $maxLinks + 1);
                    }

                    for ($i = $startPage; $i <= $endPage; $i++):
                        $activeClass = ($i == $page) ? ' active' : '';
                        echo "<li class='page-item{$activeClass}'><a href='?page=$i' class='page-link'>$i</a></li>";
                    endfor;
                    ?>

                    <?php if ($page < $totalPages): ?>
                        <li class="page-item">
                            <a href="?page=<?php echo $page + 1; ?>" class="page-link" aria-label="Siguiente">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>
                        <li class="page-item">
                            <a href="?page=<?php echo $totalPages; ?>" class="page-link" aria-label="Última">
                                <span aria-hidden="true">&raquo;&raquo;</span>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>

        <?php } else { ?>
            <div class="alert alert-info text-center mt-4 p-4 no-results-alert" role="alert">
                <i class="fas fa-info-circle fa-2x mb-2"></i>
                <!-- Mensagem correta quando a lista está vazia, mas totalFeedbacks = 0 -->
                <?php if ($totalFeedbacks === 0) { ?>
                    <h4>¡No hay feedbacks registrados!</h4>
                    <p class="mb-0">Aún no se han enviado comentarios a tu plataforma.</p>
                <?php } else { ?>
                    <h4>Error al cargar feedbacks.</h4>
                    <p class="mb-0">Verifica la conexión a la base de datos o las tags configuradas (4/5).</p>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
    
    <?php include 'includes/footer.php'; ?>

</body>

</html>