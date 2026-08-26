<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IEC Família Peniel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" type="image/x-icon" href="assets/img/logo_rbg.png">
</head>
<body>
    <div class="top-bar" style="background-color: rgb(1, 19, 51);">
        <div class="container d-flex justify-content-between align-items-center" style="color: #ffff">
            <span>♥ Bem-vindo à IEC Família Peniel</span>
            <div>
                <a href="#" target="_blank"><i class="fa-brands fa-whatsapp"></i> Fale conosco</a>
                <span class="ms-3">|</span>
                <a href="#" target="_blank" class="ms-3"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" traget="_blank" class="ms-3"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" target="_blank" class="ms-3"><i class="fa-brands fa-youtube"></i></a>
            </div>
        </div>
    </div>
    <?php include 'includes/navbar.php'; ?>
    <div id="CarroselPrincipal" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#CarroselPrincipal" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#CarroselPrincipal" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#CarroselPrincipal" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active" id="CARitem">
                <img src="assets/img/homescreen_2.png" class="d-block w-100" alt="homescreen">
                <div class="carousel-caption">
                    <p>Lugar de Encontro com Deus</p>
                    <h1>IEC Família <br> Peniel</h1>
                    <div class="d-flex gap-3">
                        <a href="pages/event_cult.php" class="btn btn-primary">
                            <i class="fa-solid fa-calendar-days"></i>
                            NOSSOS CULTOS
                        </a>
                        <a href="#" class="btn btn-outline-light">
                            <i class="fa-regular fa-circle-play"></i>
                            ASSISTIR ONLINE
                        </a>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <img src="assets/img/teste1.gif" class="d-block w-100" alt="teste1">
            </div>
            <div class="carousel-item">
                <img src="assets/img/teste2.gif" class="d-block w-100" alt="teste2">
            </div>
        </div>
        <a class="carousel-control-prev" href="#CarroselPrincipal" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Anterior</span>
        </a>
        <a class="carousel-control-next" href="#CarroselPrincipal" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Próximo</span>
        </a>
    </div>
    <section class="info-igreja container">
        <div class="container">
            <div class="info-class">
                <div class="row align-items-center">
                    <div class="col-md-3 info-item">
                        <div class="info-icon">
                            <i class="fa-regular fa-calendar-days"></i>
                        </div>
                        <div class="info-content">
                            <h6>CULTOS</h6>
                            <p>
                                DOMINGOS 18h20<br>
                                TERÇAS 19h30<br>
                                QUINTA 19h30
                            </p>
                        </div>
                    </div>
                    <div class="col-md-3 info-item">
                        <div class="info-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div class="info-content">
                            <h6>LOCALIZAÇÃO</h6>

                            <p>
                                Rua F, 417<br>
                                Ancuri, Itaitinga/CE
                            </p>
                        </div>
                    </div>
                    <div class="col-md-3 info-item">
                        <div class="info-icon">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div class="info-content">
                            <h6>COMUNIDADE</h6>
                            <p>
                                Uma igreja que ama,<br>
                                acolhe e cuida de você.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-3 info-item">
                        <div class="info-icon">
                            <i class="fa-solid fa-book-open"></i>
                        </div>
                        <div class="info-content">
                            <h6>PALAVRA</h6>
                            <p>
                                Ensinando a verdade<br>
                                que transforma vidas.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="moto-igreja mt-5">
        <div class="container">
            <!-- Cabeçalho Centralizado -->
            <div class="text-center mb-4">
                <div class="moto-title">
                    <span class="moto-icon">
                        <i class="fa-solid fa-book-bible"></i>
                    </span>
                    <h4>
                        PALAVRA QUE NOS INSPIRA
                    </h4>
                </div>
                <div class="moto-line"></div>
            </div>
            <!-- Container dos Cards -->
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-5 g-4">  
                <!-- Card 1 -->
                <div class="col">
                    <div class="card h-100 text-center py-3 px-2 border-light-subtle shadow-sm custom-card">
                        <p class="text-primary fw-semibold small mb-2 tracking-wider">SALMOS</p>
                        <div class="d-flex align-items-center justify-content-center gap-2">
                            <i class="fa-solid fa-book-open text-primary fs-5"></i>
                            <span class="versiculo-numero">
                                91
                            </span>
                        </div>
                    </div>
                </div>
                <!-- Card 2 -->
                <div class="col">
                    <div class="card h-100 text-center py-3 px-2 border-light-subtle shadow-sm custom-card">
                        <p class="text-primary fw-semibold small mb-2 tracking-wider">SALMOS</p>
                        <div class="d-flex align-items-center justify-content-center gap-2">
                            <i class="fa-solid fa-book-open text-primary fs-5"></i>
                            <span class="versiculo-numero">
                                46
                            </span>
                        </div>
                    </div>
                </div>
                <!-- Card 3 -->
                <div class="col">
                    <div class="card h-100 text-center py-3 px-2 border-light-subtle shadow-sm custom-card">
                        <p class="text-primary fw-semibold small mb-2 tracking-wider">SALMOS</p>
                        <div class="d-flex align-items-center justify-content-center gap-2">
                            <i class="fa-solid fa-book-open text-primary fs-5"></i>
                            <span class="versiculo-numero">
                                23
                            </span>
                        </div>
                    </div>
                </div>
                <!-- Card 4 -->
                <div class="col">
                    <div class="card h-100 text-center py-3 px-2 border-light-subtle shadow-sm custom-card">
                        <p class="text-primary fw-semibold small mb-2 tracking-wider">2 CRÔNICAS</p>
                        <div class="d-flex align-items-center justify-content-center gap-2">
                            <i class="fa-solid fa-book-open text-primary fs-5"></i>
                            <span class="versiculo-numero">
                                7:14
                            </span>
                        </div>
                    </div>
                </div>
                <!-- Card 5 -->
                <div class="col">
                    <div class="card h-100 text-center py-3 px-2 border-light-subtle shadow-sm custom-card">
                        <p class="text-primary fw-semibold small mb-2 tracking-wider">JEREMIAS</p>
                        <div class="d-flex align-items-center justify-content-center gap-2">
                            <i class="fa-solid fa-book-open text-primary fs-5"></i>
                            <span class="versiculo-numero">
                                33:3
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="conheca-igreja">
        <div class="container">
            <div class="row align-items-center g-5">
                <!-- IMAGEM -->
                <div class="col-12 col-lg-6">
                    <div class="conheca-imagem">
                        <img
                            src="assets/img/igreja-retiro.jpeg"
                            alt="Igreja Família Peniel"
                        >
                    </div>
                </div>
                <!-- TEXTO -->
                <div class="col-12 col-lg-6">
                    <div class="conheca-conteudo">
                        <span class="conheca-subtitulo">
                            CONHEÇA A NOSSA IGREJA
                        </span>
                        <h2>
                            Um lugar de encontro
                            <span>com Deus.</span>
                        </h2>
                        <div class="conheca-linha"></div>
                            <p>
                                Somos uma família que busca viver a Palavra
                                de Deus, crescer em comunhão e servir ao
                                próximo com amor.
                            </p>
                            <p>
                                Na Igreja Família Peniel, acreditamos que
                                cada pessoa tem um lugar e um propósito
                                dentro da família de Deus.
                            </p>
                            <a href="pages/sobrenos.php#historia.sb" class="btn btn-conheca">
                                CONHEÇA NOSSA HISTÓRIA
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
    </section>
    <section class="home-destaques">
        <div class="container">
            <div class="row g-3">
                <!-- =========================================
                 PRÓXIMOS CULTOS
                 ========================================= -->
                <div class="col-12 col-lg-3">
                    <div class="home-box">
                        <div class="home-box-header">
                            <h3>
                                <i class="fa-regular fa-calendar-days"></i>
                                Próximos Cultos
                            </h3>
                            <a href="pages/event_cult.php#cultos_event">
                                Ver todos
                            </a>
                        </div>
                        <!-- Culto 1 -->
                        <div class="culto-item">
                            <div class="culto-data">
                                <strong>DOM</strong>
                                <span>26</span>
                                <small>MAI</small>
                            </div>
                            <div class="culto-info">
                                <h4>Culto da Família</h4>
                                <div class="culto-detalhes">
                                    <span>
                                        <i class="fa-regular fa-clock"></i>
                                        18h00
                                    </span>
                                    <span class="culto-tipo">
                                        Presencial
                                    </span>
                                </div>
                            </div>
                        </div>
                        <!-- Culto 2 -->
                        <div class="culto-item">
                            <div class="culto-data">
                                <strong>QUA</strong>
                                <span>29</span>
                                <small>MAI</small>
                            </div>
                            <div class="culto-info">
                                <h4>Culto de Oração</h4>
                                    <div class="culto-detalhes">
                                        <span>
                                            <i class="fa-regular fa-clock"></i>
                                            19h30
                                        </span>
                                        <span class="culto-tipo">
                                            Presencial
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- =========================================
                    EVENTOS
                    ========================================= -->
            <div class="col-12 col-lg-3">
                <div class="home-box">
                    <div class="home-box-header">
                        <h3>
                            <i class="fa-regular fa-calendar-check"></i>
                            Eventos
                        </h3>
                            <a href="pages/event_cult.php#proximo_events">
                                Ver todos
                            </a>
                        </div>
                        <!-- Evento 1 -->
                        <div class="evento-item">
                            <img
                                src="assets/img/eventos/evento-01.jpg"
                                alt="Conferência de Avivamento"
                            >
                            <div class="evento-info">
                                <h4>
                                    Conferência de Avivamento
                                </h4>
                                <small>
                                    15 a 16 de Junho
                                </small>
                                <p>
                                    Dois dias de muito louvor,
                                    palavra e presença de Deus.
                                </p>
                            </div>
                        </div>
                        <!-- Evento 2 -->
                        <div class="evento-item">
                            <img
                                src="assets/img/eventos/evento-02.jpg"
                                alt="Encontro de Casais"
                            >
                            <div class="evento-info">
                                <h4>
                                    Encontro de Casais
                                </h4>
                                <small>
                                    22 de Junho
                                </small>
                                <p>
                                    Fortalecendo lares segundo
                                    os propósitos de Deus.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- =========================================
                            MINISTÉRIOS
                ========================================= -->
                <div class="col-12 col-lg-3">
                    <div class="home-box">
                        <div class="home-box-header">
                            <h3>
                                <i class="fa-solid fa-people-group"></i>
                                Ministérios
                            </h3>
                            <a href="pages/ministerio.php">
                                Ver todos
                            </a>
                        </div>
                        <!-- Ministério 2 -->
                        <div class="ministerio-item">   
                            <div class="ministerio-icon">
                                <i class="fa-solid fa-music"></i>
                            </div>  
                            <div>
                                <h4>Louvor</h4>
                                <p>
                                    Adorando com excelência
                                </p>
                            </div>
                        </div>
                        <!-- Ministério 3 -->
                        <div class="ministerio-item">
                            <div class="ministerio-icon">
                                <i class="fa-solid fa-face-smile"></i>
                            </div>
                            <div>
                                <h4>Infantil</h4>
                                <p>
                                    Cuidando do nosso futuro
                                </p>
                            </div>
                        </div>
                        <!-- Ministério 4 -->
                        <div class="ministerio-item">
                            <div class="ministerio-icon">
                                <i class="fa-solid fa-hand-holding-heart"></i>
                            </div>
                            <div>
                                <h4>Intercessão</h4>
                                <p>
                                    Orando sem cessar
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- =========================================
                            ASSISTA ONLINE
                ========================================= -->
                <div class="col-12 col-lg-3">
                    <div class="home-box online-box">
                        <div class="home-box-header">
                            <h3>
                                <i class="fa-solid fa-play"></i>
                                Assista Online
                            </h3>
                        </div>
                        <!-- Vídeo -->
                        <div class="live-video">
                            <img
                                src="assets/img/culto-online.jpg"
                                alt="Culto ao vivo"
                            >
                            <span class="ao-vivo">
                                AO VIVO
                            </span>
                            <div class="play-button">
                                <i class="fa-solid fa-play"></i>
                            </div>
                        </div>
                        <div class="online-info">
                            <h4>
                                Culto ao Vivo
                            </h4>
                            <p>
                                Participe do nosso culto em tempo real.
                            </p>
                            <a href="#" class="btn btn-online">
                                ASSISTIR AGORA
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="assets/js/style.js"></script>
</body>
</html>