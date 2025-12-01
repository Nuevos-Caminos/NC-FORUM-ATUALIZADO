<?php
// A SOLUÇÃO: Garante que a sessão seja iniciada ANTES de qualquer outra coisa.
session_start(); 

// Inclui funções essenciais, como conexão com o banco e dados da sessão
include('includes/post_functions.php'); 
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enviar Feedback - Foro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="css/feedback.css">
    <link rel="stylesheet" href="css/navbar.css">

    <style>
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
    <br><br>

    <div class="container" style="max-width: 800px;">

        <h1 class="text-center mb-4">Enviar Feedback</h1>
        <p class="text-center text-muted mb-5">¡Tu opinión es muy importante para nosotros! Utiliza el siguiente formulario para enviarnos tus sugerencias, críticas o comentarios sobre el sitio web o la aplicación.</p>

        <?php
        // MODIFICADO: Verifica a mensagem de sucesso na SESSÃO
        if (isset($_SESSION['sucess_message'])) {
            // Adicionamos um ID único 'feedback-success-alert' para o JavaScript encontrar
            echo '
            <div id="feedback-success-alert" class="alert alert-success text-center" role="alert">
                <strong>¡Éxito!</strong> ' . htmlspecialchars($_SESSION['sucess_message']) . '
            </div>';
            // Limpa a mensagem da sessão para não aparecer de novo
            unset($_SESSION['sucess_message']);
        }
        ?>

        <div class="post">
            <form action="submit_post.php" method="POST">
                <div class="mb-4">
                    <label for="feedback-tag" class="form-label">Esta opinión es sobre:</label>
                    <select name="tag_id" id="feedback-tag" class="form-select" required>
                        <option value="" disabled selected>Seleccione una opción...</option>
                        <option value="5">Sitio Web</option>
                        <option value="4">Aplicación</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label for="feedback-content" class="form-label">Su opinión:</label>
                    <textarea id="feedback-content" name="content" class="form-control" rows="6" placeholder="Escribe tu feedback aquí..." required></textarea>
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
        // Procura pelo elemento da mensagem de sucesso
        const successAlert = document.getElementById('feedback-success-alert');

        // Se o elemento existir na página...
        if (successAlert) {
            // Define um temporizador de 5000 milissegundos (5 segundos)
            setTimeout(() => {
                // Primeiro, muda a opacidade para 0 para iniciar o efeito de fade out
                successAlert.style.opacity = '0';
                
                // Espera a transição do fade out terminar (500ms, definido no CSS)
                // para então remover o elemento completamente, evitando espaços em branco.
                setTimeout(() => {
                    successAlert.remove();
                }, 500);

            }, 5000);
        }
    </script>
</body>
</html>