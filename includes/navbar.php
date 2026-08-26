<?php require_once __DIR__ . '/config.php' ?>
<nav class="navbar navbar-expand-lg sticky-top" style="background-color: #ffff;" data-bs-theme="light">
        <div class="container">
            <a class="navbar-brand" href="<?= BASE_URL ?>/index.php">
                <img class="d-inline-block align-top" src="<?= BASE_URL ?>/assets/img/logo_rbg.png" alt="Igreja Evangélica Congregacional Família Peniel">
                <span>Igreja Evangélica Congregacional<br> Família Peniel</span>           
            </a>
            <button 
                class="navbar-toggler" 
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNavDropdown"
                aria-controls="navbarNavDropdown"
                aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse align-items-center" id="navbarNavDropdown">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-corrent="page" href="<?= BASE_URL ?>/index.php">
                            HOME
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="<?= BASE_URL ?>/pages/sobrenos.php">SOBRE NÓS</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            DEPARTAMENTOS
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/pages/departamentos/uhec.php">UHEC</a></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/pages/departamentos/uaf.php">UAF</a></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/pages/departamentos/umec.php">UMEC</a></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/pages/departamentos/uac.php">UAC</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" area-current="page" href="<?= BASE_URL ?>/pages/ministerio.php">MINISTÉRIOS</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" area-current="page" href="<?= BASE_URL ?>/pages/event_cult.php">EVENTOS</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" area-current="page" href="<?= BASE_URL ?>/pages/contato.php">CONTATO</a>
                    </li>
                </ul>
                <a href="#" class="btn btn-login">
                    <i class="fa-solid fa-user"></i>
                    ENTRAR
                </a>
            </div>
        </div>
    </nav>