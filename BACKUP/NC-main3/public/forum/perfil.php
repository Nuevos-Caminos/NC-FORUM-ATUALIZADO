<?php
// Inclua a conexão com o banco de dados e funções
include('includes/post_functions.php');

// Verifique se o usuário está logado, caso contrário redirecione-o
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Consulta para buscar informações do usuário e o caminho da imagem do perfil
// Usando um LEFT JOIN para garantir que o perfil seja exibido mesmo sem imagem
$query = "
    SELECT u.username, u.email, up.profile_image
    FROM users u
    LEFT JOIN user_profiles up ON u.id = up.user_id
    WHERE u.id = ?
";
$stmt = $pdo->prepare($query);
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Se o usuário não for encontrado (por algum motivo), redirecionar para a página de login
if (!$user) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <title>Foro - Mi Perfil</title>
    <link rel="stylesheet" href="css/Forum.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/foto.css">
    <style>
        .profile-container {
            max-width: 800px;
            margin-top: 120px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .profile-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        .profile-image-container {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            overflow: hidden;
            border: 5px solid #03b3a7;
            background-color: #ddd;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-right: 20px;
            flex-shrink: 0;
        }
        .profile-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .profile-info {
            flex-grow: 1;
        }
        .profile-info h1 {
            font-size: 2.5rem;
            color: #162e44;
            margin-bottom: 5px;
        }
        .profile-info p {
            color: #6c757d;
            font-size: 1.1rem;
        }
        .form-upload {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
        }
        .form-upload label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
        }
        .btn-upload {
            background-color: #03b3a7;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .btn-upload:hover {
            background-color: #162e44;
        }
        .nav-custom .navbar-brand {
    display: flex;
    align-items: center;
    font-weight: bold; /* Adiciona o peso da fonte */
    font-size: 1.1rem; /* Adiciona o tamanho da fonte */
    transition: color 0.3s ease; /* Mantém a transição de cor */
    color: #03b3a7;
}
    </style>
</head>
<body style="overflow-x: hidden;">
    <?php include 'includes/navbar.php'; ?>

    <div class="container profile-container">
        <div class="profile-header">
            <div class="profile-image-container">
                <?php if (!empty($user['profile_image'])): ?>
                    <img src="uploads/profiles/<?= htmlspecialchars($user['profile_image']); ?>" alt="Foto de Perfil" class="profile-image">
                <?php else: ?>
                    <span style="font-size: 60px; color: #162e44;"><?= strtoupper(substr($user['username'], 0, 1)); ?></span>
                <?php endif; ?>
            </div>
            <div class="profile-info">
                <h1><?= htmlspecialchars($user['username']); ?></h1>
                <p><i class="fas fa-envelope"></i> <?= htmlspecialchars($user['email']); ?></p>
            </div>
        </div>

        <div class="form-upload">
            <h5>Actualizar foto de perfil</h5>
            <form action="upload_profile_image.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="profileImage" class="form-label">Elige una nueva imagen:</label>
                    <input class="form-control" type="file" id="profileImage" name="profileImage" required>
                </div>
                <button type="submit" class="btn-upload">Guardar Foto</button>
            </form>
        </div>
    </div><br><br>

    <?php include 'includes/footer.php'; ?>
</body>
</html>