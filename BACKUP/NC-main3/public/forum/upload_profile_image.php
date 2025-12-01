<?php
include('includes/post_functions.php'); // Inclui a conexão com o banco de dados e sessões

if (!isset($_SESSION['user_id'])) {
    die("Você precisa estar logado para fazer o upload de uma imagem.");
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profileImage'])) {
    $file = $_FILES['profileImage'];
    $fileName = $file['name'];
    $fileTmpName = $file['tmp_name'];
    $fileSize = $file['size'];
    $fileError = $file['error'];
    $fileType = $file['type'];

    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowed = array('jpg', 'jpeg', 'png', 'gif');

    if (in_array($fileExt, $allowed)) {
        if ($fileError === 0) {
            if ($fileSize < 5000000) { // Limite de 5MB
                $fileNameNew = uniqid('profile_', true) . "." . $fileExt;
                $fileDestination = 'uploads/profiles/' . $fileNameNew;
                
                if (move_uploaded_file($fileTmpName, $fileDestination)) {
                    // Verifica se o usuário já tem uma foto de perfil
                    $queryCheck = "SELECT profile_image FROM user_profiles WHERE user_id = ?";
                    $stmtCheck = $pdo->prepare($queryCheck);
                    $stmtCheck->execute([$user_id]);
                    $existingImage = $stmtCheck->fetchColumn();

                    // Se já existir, remove a imagem antiga
                    if ($existingImage) {
                        unlink('uploads/profiles/' . $existingImage);
                    }

                    // Prepara a query de UPDATE ou INSERT
                    $query = "
                        INSERT INTO user_profiles (user_id, profile_image) VALUES (?, ?)
                        ON DUPLICATE KEY UPDATE profile_image = ?
                    ";
                    $stmt = $pdo->prepare($query);
                    $stmt->execute([$user_id, $fileNameNew, $fileNameNew]);

                    header("Location: perfil.php?uploadsuccess");
                    exit();
                } else {
                    die("Erro ao mover o arquivo.");
                }
            } else {
                die("Sua imagem é muito grande. O limite é 5MB.");
            }
        } else {
            die("Ocorreu um erro no upload da imagem.");
        }
    } else {
        die("Você não pode fazer upload de arquivos deste tipo.");
    }
} else {
    header("Location: perfil.php");
    exit();
}
?>