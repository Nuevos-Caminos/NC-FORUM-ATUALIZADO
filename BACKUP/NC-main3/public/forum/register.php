<?php
include('db.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $email = $_POST['email'];

    // Verificar se o e-mail já está em uso
    $query = "SELECT * FROM users WHERE email = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['error'] = "E-mail já está em uso.";
    } else {
        // Inserir o novo usuário no banco de dados
        $query = "INSERT INTO users (username, password, email) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$username, $password, $email]);

        // Redireciona para a página de login com uma mensagem de sucesso
        $_SESSION['success'] = "¡Registro exitoso! Por favor, inicia sesión.";
        header('Location: login.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Registro</title>
    <link rel="stylesheet" href="css/Login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="is-register-page">
    <canvas id="background-canvas"></canvas>
    <div class="login-page fade-in">
        
        <div class="register-panel">
            <h1>¡Bienvenido!</h1>
            <p>Ingresa tus datos para acceder a tu cuenta.</p>
            <button class="btn-register-panel" onclick="startTransition('login.php')">Iniciar Sesión</button>
        </div>

        <div class="login-form-container">
            <div class="login-header">
                <h1>¡Regístrate!</h1>
                <h4>Crea una cuenta para comenzar a usar la aplicación.</h4>
            </div>

            <?php
            // Mostrar mensagens de erro ou sucesso
            if (isset($_SESSION['success'])) {
                echo '<p class="success-message">' . $_SESSION['success'] . '</p>';
                unset($_SESSION['success']);
            }
            if (isset($_SESSION['error'])) {
                echo '<p class="error-message">' . $_SESSION['error'] . '</p>';
                unset($_SESSION['error']);
            }
            ?>

            <form action="" method="POST" class="login-form">
                <div class="input-group">
                    <label for="username">Nombre de usuario</label>
                    <div class="input-with-icon">
                        <input type="text" id="username" name="username" placeholder="Ingresa tu usuario...." required>
                        <i class="fa-solid fa-user"></i>
                    </div>
                </div>

                <div class="input-group">
                    <label for="email">Correo electrónico</label>
                    <div class="input-with-icon">
                        <input type="email" id="email" name="email" placeholder="Ingresa tu correo...." required>
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                </div>

                <div class="input-group">
                    <label for="password">Contraseña</label>
                    <div class="input-with-icon">
                        <input type="password" id="password" name="password" placeholder="Ingresa tu contraseña..." required>
                        <i class="fa fa-eye-slash" id="togglePassword"></i>
                    </div>
                </div>

                <button type="submit" name="register" class="btn-primary">Registrarse</button>
            </form>
        </div>
    </div>
    <script src="js/transition.js"></script>
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');
        togglePassword.addEventListener('click', function (e) {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>

    <script>
        function validateForm() {
            const password = document.getElementById("password").value;
            const username = document.getElementById("username").value;

            if (username.length < 2) {
                alert("O nome de usuário deve ter pelo menos 2 caracteres.");
                return false;
            }

            const passwordRegex = /^(?=.*[A-Z])(?=.*\d).{5,}$/;
            if (!passwordRegex.test(password)) {
                alert("A senha deve ter pelo menos 5 caracteres, incluindo uma letra maiúscula e um número.");
                return false;
            }

            return true;
        }
    </script>

    <script>
        // Lógica da animação de fundo
        const canvas = document.getElementById('background-canvas');
        const ctx = canvas.getContext('2d');
        let particles = [];
        let mouse = { x: null, y: null, radius: 150 };

        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;

        // Atualiza o tamanho do canvas quando a janela for redimensionada
        window.addEventListener('resize', () => {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
            // Opcional: recriar as partículas para se adaptarem ao novo tamanho
            particles = [];
            init();
        });

        // Captura a posição do mouse
        window.addEventListener('mousemove', (event) => {
            mouse.x = event.x;
            mouse.y = event.y;
        });

        class Particle {
            constructor(x, y, size, speedY) {
                this.x = x;
                this.y = y;
                this.size = size;
                this.speedY = speedY;
                this.color = 'hsla(175, 97%, 36%, 1)'; // Cor da partícula
                this.opacity = 0.5;
            }

            draw() {
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fillStyle = this.color;
                ctx.fill();
            }

            update() {
                // Efeito de queda (chuva)
                this.y += this.speedY;

                // Se a partícula sair da tela, a reposiciona no topo
                if (this.y > canvas.height) {
                    this.y = 0 - this.size;
                    this.x = Math.random() * canvas.width;
                }

                // Efeito de rastro ao passar o mouse
                if (mouse.x && mouse.y) {
                    const dx = mouse.x - this.x;
                    const dy = mouse.y - this.y;
                    const distance = Math.sqrt(dx * dx + dy * dy);
                    const forceDirectionX = dx / distance;
                    const forceDirectionY = dy / distance;
                    const maxDistance = mouse.radius;

                    if (distance < maxDistance) {
                        const pushForce = (maxDistance - distance) / maxDistance;
                        const directionX = forceDirectionX * pushForce * -2;
                        const directionY = forceDirectionY * pushForce * -2;
                        this.x -= directionX;
                        this.y -= directionY;
                    }
                }
            }
        }

        function init() {
            particles = [];
            const numberOfParticles = (canvas.width * canvas.height) / 9000;
            for (let i = 0; i < numberOfParticles; i++) {
                const x = Math.random() * canvas.width;
                const y = Math.random() * canvas.height;
                const size = Math.random() * 2 + 1; // Tamanho das partículas
                const speedY = Math.random() * 1.5 + 0.5; // Velocidade de queda
                particles.push(new Particle(x, y, size, speedY));
            }
        }

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height); // Limpa o canvas

            // Opcional: adicionar um fundo semi-transparente para o efeito de rastro
            ctx.fillStyle = 'rgba(240, 242, 245, 0.1)';
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            particles.forEach(particle => {
                particle.update();
                particle.draw();
            });
            requestAnimationFrame(animate);
        }

        init();
        animate();
    </script>
</body>
</html>