<?php
session_start();
include('db.php');
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enviar Feedback</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

    <link rel="stylesheet" href="css/feedback.css">
    <link rel="stylesheet" href="css/navbar.css">

    <style>
        .nav-custom .navbar-brand {
            display: flex;
            align-items: center;
            font-weight: bold;
            font-size: 1.1rem;
            transition: color 0.3s ease;
            color: #03b3a7;
        }

        #feedback-success-alert {
            transition: opacity 0.5s ease;
        }
    </style>
</head>

<body style="overflow-x: hidden;">

    <?php include 'includes/navbar.php'; ?>
    <br><br>

    <div class="container" style="max-width: 800px;">

        <h1 class="text-center mb-4">Enviar Feedback</h1>
        <p class="text-center text-muted mb-5">
            Sua opinião é muito importante! Envie sugestões, críticas ou comentários sobre o Site ou Aplicativo.
        </p>

        <?php
        // Exibir mensagem de sucesso
        if (isset($_SESSION['sucess_message'])) {
            echo '
            <div id="feedback-success-alert" class="alert alert-success text-center" role="alert">
                <strong>Sucesso!</strong> ' . htmlspecialchars($_SESSION['sucess_message']) . '
            </div>';
            unset($_SESSION['sucess_message']);
        }
        ?>

        <div class="post">
            <form action="submit_post.php" method="POST">
                
                <!-- SELEÇÃO DO TIPO DO FEEDBACK -->
                <div class="mb-4">
                    <label for="feedback-tag" class="form-label">Este feedback é sobre:</label>
                    <select name="tag_id" id="feedback-tag" class="form-select" required>
                        <option value="" disabled selected>Selecione uma opção...</option>
                        <option value="5">Site Web</option>
                        <option value="4">Aplicativo</option>
                    </select>
                </div>
                
                <!-- TEXTO DO FEEDBACK -->
                <div class="mb-3">
                    <label for="feedback-content" class="form-label">Seu Feedback:</label>
                    <textarea id="feedback-content" name="content" class="form-control" rows="6" placeholder="Escreva seu feedback..." required></textarea>
                </div>
                
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">Enviar Feedback</button>
                </div>
            </form>
        </div>
    </div>

    <br><br>
    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const successAlert = document.getElementById('feedback-success-alert');

        if (successAlert) {
            setTimeout(() => {
                successAlert.style.opacity = '0';
                setTimeout(() => successAlert.remove(), 500);
            }, 5000);
        }
    </script>

</body>
</html>
