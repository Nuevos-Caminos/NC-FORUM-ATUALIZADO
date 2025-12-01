<?php

require_once('includes/check_admin.php'); 

include('Includes/search_delete_user.php'); // Incluye el archivo PHP para usar sus funciones
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración | Usuarios</title>
    <!-- Incluyendo Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Ícones Font Awesome 5.15.3 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="css/navbar.css">
    <!-- NOVO CSS MODERNIZADO -->
    <link rel="stylesheet" href="css/adminUser.css">
</head>

<body class="admin-body">
    <!-- Scripts Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        xintegrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
        xintegrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy"
        crossorigin="anonymous"></script>

    <?php include 'includes/navbar.php'; ?>

    <!-- Contenedor principal con la clase customizada 'admin-container' -->
    <div class="container admin-container my-5 p-4 p-md-5"> 
        <h1 class="text-center mb-5 admin-title">Gestión de Usuarios <i class="fas fa-users-cog ms-2"></i></h1>

        <!-- Sección de Búsqueda en un Card Moderno -->
        <div class="card search-card shadow-lg mb-5 border-0">
            <div class="card-body p-4">
                <form method="POST">
                    <div class="row g-3 align-items-center">
                        <div class="col-sm-9 col-lg-10">
                            <input type="text" class="form-control form-control-lg search-input" id="search" name="search" 
                                placeholder="Buscar por nombre o correo electrónico..." 
                                value="<?php echo isset($_POST['search']) ? htmlspecialchars($_POST['search']) : ''; ?>">
                        </div>
                        <div class="col-sm-3 col-lg-2">
                            <button type="submit" class="btn btn-primary btn-lg w-100 search-btn">
                                <i class="fas fa-search me-1"></i> Buscar
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <?php if (!empty($users)) { ?>
            <h3 class="mb-3 results-heading">Resultados Encontrados (<?php echo count($users); ?>)</h3>
            
            <!-- Card Principal para la Tabla de Usuarios -->
            <div class="card users-list-card shadow-lg border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <!-- Tabla de Usuarios Estilizada -->
                        <table class="table table-hover align-middle user-table">
                            <thead class="table-header">
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Nombre de Usuario</th>
                                    <th scope="col">Correo Electrónico</th>
                                    <th scope="col" class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user) { ?>
                                    <tr class="user-row">
                                        <th data-label="ID" scope="row" class="user-id-cell"><?php echo htmlspecialchars($user['id']); ?></th>
                                        <td data-label="Nombre de Usuario" class="user-name-cell">
                                            <i class="fas fa-user-circle me-2"></i><?php echo htmlspecialchars($user['username']); ?>
                                        </td>
                                        <td data-label="Correo Electrónico" class="user-email-cell"><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td data-label="Acciones" class="text-center user-actions-cell">
                                            <form method="POST" action="Includes/search_delete_user.php" class="d-inline">
                                                <input type="hidden" name="delete_user_id" value="<?php echo $user['id']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm action-btn delete-btn" 
                                                    onclick="return confirm('¡ATENCIÓN! ¿Estás seguro de que deseas ELIMINAR al usuario <?php echo htmlspecialchars($user['username']); ?>?')">
                                                    <i class="fas fa-trash-alt me-1"></i> Eliminar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Paginación -->
            <nav aria-label="Navegación de páginas">
                <ul class="pagination justify-content-center mt-4">
                    <?php 
                    // Asegura que el término de búsqueda se pase a la paginación
                    $searchTerm = urlencode(isset($_POST['search']) ? $_POST['search'] : '');
                    
                    if ($page > 1): ?>
                        <li class="page-item">
                            <a href="?page=1&search=<?php echo $searchTerm; ?>" class="page-link" aria-label="Primera">
                                <span aria-hidden="true">&laquo;&laquo;</span>
                            </a>
                        </li>
                        <li class="page-item">
                            <a href="?page=<?php echo $page - 1; ?>&search=<?php echo $searchTerm; ?>" class="page-link" aria-label="Anterior">
                                <span aria-hidden="true">&laquo;</span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php
                    // Lógica de paginación mejorada
                    $maxLinks = 5;
                    $startPage = max(1, $page - floor($maxLinks / 2));
                    $endPage = min($totalPages, $startPage + $maxLinks - 1);

                    // Reajusta el startPage si el endPage es limitado
                    if ($endPage - $startPage + 1 < $maxLinks && $startPage > 1) {
                        $startPage = max(1, $endPage - $maxLinks + 1);
                    }

                    for ($i = $startPage; $i <= $endPage; $i++):
                        $activeClass = ($i == $page) ? ' active' : '';
                        echo "<li class='page-item{$activeClass}'><a href='?page=$i&search=$searchTerm' class='page-link'>$i</a></li>";
                    endfor;
                    ?>

                    <?php if ($page < $totalPages): ?>
                        <li class="page-item">
                            <a href="?page=<?php echo $page + 1; ?>&search=<?php echo $searchTerm; ?>" class="page-link" aria-label="Siguiente">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>
                        <li class="page-item">
                            <a href="?page=<?php echo $totalPages; ?>&search=<?php echo $searchTerm; ?>" class="page-link" aria-label="Última">
                                <span aria-hidden="true">&raquo;&raquo;</span>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>

        <?php } elseif (isset($_POST['search']) && empty($users)) { ?>
            <!-- Mensaje de error estilizado -->
            <div class="alert alert-danger text-center mt-4 p-4 no-results-alert" role="alert">
                <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                <h4>¡Ningún usuario encontrado!</h4>
                <p class="mb-0">Intenta buscar por un nombre o correo electrónico diferente.</p>
            </div>
        <?php } ?>
    </div>
    
    <?php include 'includes/footer.php'; ?>

</body>

</html>