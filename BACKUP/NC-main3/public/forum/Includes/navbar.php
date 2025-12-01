<nav class="navbar navbar-expand-lg fixed-top nav-custom">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <img src="img/Logo_Novaa.png" class="logo" alt="NC - Foro Logo">
            NC - Foro
        </a>
        
        <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse d-none d-lg-flex" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="./index.php">Home</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="navbarDropdownEtiquetas" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Categoría
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdownEtiquetas">
                        <li><a class="dropdown-item" href="hogarF.php">Hogar</a></li>
                        <li><a class="dropdown-item" href="empreabilidadF.php">Empreabilidad</a></li>
                        <li><a class="dropdown-item" href="consejosF.php">Consejos</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="./feedbackF.php">Feedback</a>
                </li>
            </ul>

            <div class="d-flex align-items-center ms-auto">
                <form class="d-flex">
                    <div class="input-group search-custom">
                        <input type="search" class="form-control form-control-custom" placeholder="Buscar..." aria-label="Search">
                        <button class="btn btn-search" type="submit">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                            </svg>
                        </button>
                    </div>
                </form>
                
                <ul class="navbar-nav mb-2 mb-lg-0">
                    <?php
                    // Inicia a sessão se ainda não foi iniciada para evitar erros
                    if (session_status() == PHP_SESSION_NONE) {
                        session_start();
                    }

                    if (isset($_SESSION['username'])) {
                        echo '<li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownUser" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Tu cuenta
                                </a>
                                <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="navbarDropdownUser">';
                        
                        // *** INÍCIO DA MODIFICAÇÃO PARA DESKTOP ***
                        // Verifica se o usuário é 'admin'
                        if ($_SESSION['username'] === 'admin') {
                            echo '<li><a class="dropdown-item" href="admin.php">⚙️ Admin Posts</a></li>';
                            echo '<li><a class="dropdown-item" href="adminUser.php">⚙️ Admin Usuarios</a></li>';
                        }
                        // *** FIM DA MODIFICAÇÃO PARA DESKTOP ***

                        echo '      <li><a class="dropdown-item" href="Perfil.php">Tu perfil</a></li>
                                    <li><a class="dropdown-item" href="PostUser.php">Tus posts</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="logout.php" id="outID">Sair</a></li>
                                </ul>
                              </li>';
                    } else {
                        echo '<li class="nav-item">
                                <a class="nav-link" href="login.php">Login</a>
                              </li>';
                    }
                    ?>
                </ul>
            </div>
        </div>
    </div>
</nav>


<div class="offcanvas offcanvas-end text-bg-dark" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
    <div class="offcanvas-header">
        <img src="img/Logo_Novaa.png" class="logo" alt="NC - Foro Logo" style="width: 40px; height: 40px; margin-right: 10px;">
        <h5 class="offcanvas-title" id="offcanvasNavbarLabel">NC - Foro</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
            <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="./index.php">Home</a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Categoría
                </a>
                <ul class="dropdown-menu dropdown-menu-dark">
                    <li><a class="dropdown-item" href="hogarF.php">Hogar</a></li>
                    <li><a class="dropdown-item" href="empreabilidadF.php">Empreabilidad</a></li>
                    <li><a class="dropdown-item" href="consejosF.php">Consejos</a></li>
                </ul>
            </li>
            <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="./feedbackF.php">Feedback</a>
            </li>
            <?php
            if (isset($_SESSION['username'])) {
                echo '<li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Tu cuenta
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark">';

                // *** INÍCIO DA MODIFICAÇÃO PARA MOBILE ***
                // Verifica se o usuário é 'admin'
                if ($_SESSION['username'] === 'admin') {
                    echo '<li><a class="dropdown-item" href="admin.php">⚙️ Admin Posts</a></li>';
                    echo '<li><a class="dropdown-item" href="adminUser.php">⚙️ Admin Usuarios</a></li>';
                }
                // *** FIM DA MODIFICAÇÃO PARA MOBILE ***

                echo '      <li><a class="dropdown-item" href="Perfil.php">Tu perfil</a></li>
                            <li><a class="dropdown-item" href="PostUser.php">Tus posts</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php" id="outID">Sair</a></li>
                        </ul>
                      </li>';
            } else {
                echo '<li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                      </li>';
            }
            ?>
        </ul>
        <form class="d-flex mt-3" action="search_results.php" method="GET">
            <input class="form-control me-2" id="search-input" name="query" type="search" placeholder="Escribe aquí..." aria-label="Search">
            <button class="btn btn-success" type="submit">Buscar</button>
        </form>
    </div>
</div>