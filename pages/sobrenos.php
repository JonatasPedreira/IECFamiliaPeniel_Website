<?php require_once __DIR__ . '/../includes/config.php' ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre nós</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/stylesb.css">
    <link rel="icon" type="image/x-icon" href="<?= BASE_URL ?>/assets/img/logo_rbg.png">
</head>
<body>
    <div class="top-bar" style="background-color: rgb(1, 19, 51);">
        <div class="container d-flex justify-content-between align-items-center" style="color: #ffff">
            <span>♥ IEC Família Peniel</span>
            <div>
                <a href="#" target="_blank"><i class="fa-brands fa-whatsapp"></i> Fale conosco</a>
                <span class="ms-3">|</span>
                <a href="#" target="_blank" class="ms-3"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" traget="_blank" class="ms-3"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" target="_blank" class="ms-3"><i class="fa-brands fa-youtube"></i></a>
            </div>
        </div>
    </div>
    <?php include '../includes/navbar.php'; ?>
    <!-- ==========================================
        BANNER PARALLAX
    ========================================== -->
    <section id="info-nos">
        <div class="parallax-img">
            <div class="parallax-overlay">
                <div class="container">
                    <div class="parallax-content">
                        <span>IEC FAMÍLIA PENIEL</span>
                        <h1>Sobre Nós</h1>
                        <p>
                            Conheça nossa história, nossa missão
                            e a nossa caminhada como igreja.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ==========================================
        INTRODUÇÃO
    ========================================== -->
    <section class="sobre-intro py-5">
        <div class="container">
            <!-- Título -->
            <div class="text-center mb-4">
                <h2 class="section-title">
                    SOBRE NÓS
                </h2>
                <div class="sb_line"></div>
                <p class="section-subtitle">
                    Um pouco da nossa história e daquilo que nos une.
                </p>
            </div>
            <!-- Texto -->
            <div class="intro-text">
                <p>
                    A Igreja Evangélica Congregacional Família Peniel é uma
                    comunidade de fé dedicada a anunciar a Palavra de Deus,
                    acolher pessoas e fortalecer famílias através do
                    evangelho de Jesus Cristo.
                </p>
                <p>
                    Somos uma igreja que busca viver a fé de maneira prática,
                    servindo a Deus e ao próximo, cultivando comunhão,
                    discipulado, oração e amor entre os irmãos.
                </p>
                <p>
                    Nossa caminhada é construída por pessoas que acreditam
                    que a igreja deve ser um lugar de encontro com Deus,
                    crescimento espiritual e transformação de vidas.
                </p>
            </div>
        </div>
    </section>
    <!-- ==========================================
        NOSSA HISTÓRIA
    ========================================== -->
    <section class="historia-section py-5" id="historia.sb">
        <div class="container">
            <div class="historia-card">
                <div class="row g-0 align-items-stretch">
                    <!-- Texto -->
                    <div class="col-lg-6">
                        <div class="historia-content">
                            <span class="section-tag">
                                NOSSA CAMINHADA
                            </span>
                            <h2>
                                Nossa História
                            </h2>
                            <div class="sb_line2"></div>
                            <p>
                                Nossa história é formada por pessoas que,
                                ao longo dos anos, dedicaram suas vidas ao
                                serviço de Deus e à construção de uma
                                comunidade fundamentada na fé cristã.
                            </p>
                            <p>
                                Desde o início, nossa igreja tem buscado
                                permanecer fiel aos princípios da Palavra
                                de Deus, acolhendo famílias e anunciando
                                a mensagem do evangelho.
                            </p>
                            <p>
                                Cada geração contribuiu para aquilo que
                                somos hoje. Seguimos olhando para o futuro
                                com fé, esperança e o desejo de continuar
                                sendo um lugar de encontro com Deus.
                            </p>
                        </div>
                    </div>
                    <!-- Imagem -->
                    <div class="col-lg-6">
                        <div class="historia-image">
                            <img
                                src="<?= BASE_URL ?>/assets/img/igreja_ex.png"
                                alt="Igreja Família Peniel"
                            >
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ==========================================
        NOSSA ESCOLA
    ========================================== -->
    <section class="escola-section py-5">
        <div class="container">
            <!-- Título -->
            <div class="text-center mb-5">
                <span class="section-tag">
                    EDUCAÇÃO
                </span>
                <h2 class="section-title">
                    Seminário Teológico Congregacional Familía Peniel
                </h2>
                <div class="sb_line"></div>
                <p class="section-subtitle">
                    Educação e formação para uma vida fundamentada
                    nos princípios da Palavra de Deus.
                </p>
            </div>
            <div class="row align-items-center g-5">
                <!-- Imagem -->
                <div class="col-lg-6">
                    <div class="escola-image">
                        <img
                            src="<?= BASE_URL ?>/assets/img/STC_FP.png"
                            alt="Nossa Escola"
                        >
                    </div>
                </div>
                <!-- Texto -->
                <div class="col-lg-6">
                    <div class="escola-content">
                        <h3>
                            Formação e aprendizado
                        </h3>
                        <p>
                            O STC Família Peniel possui um papel importante na
                            formação e no crescimento daqueles que fazem
                            parte da nossa comunidade.
                        </p>
                        <p>
                            Através do ensino, buscamos proporcionar
                            conhecimento, comunhão e crescimento,
                            contribuindo para a formação de uma nova
                            geração comprometida com Deus e com o próximo.
                        </p>
                        <a href="#" class="btn btn-primary mt-3">
                            <i class="fa-solid fa-arrow-right me-2"></i>
                            Saiba mais
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ==========================================
        DIRETORIA
    ========================================== -->
    <section class="diretoria-section py-5">
        <div class="container">
            <!-- Cabeçalho -->
            <div class="text-center mb-5">
                <span class="section-tag">
                    LIDERANÇA
                </span>
                <h2 class="section-title">
                    Nossa Diretoria
                </h2>
                <div class="sb_line"></div>
                <p class="section-subtitle">
                    Conheça aqueles que servem e contribuem para a
                    liderança da nossa igreja.
                </p>
            </div>
            <!-- Cards -->
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 justify-content-center">
                <!-- DIRETOR 1 -->
                <div class="col">
                    <div class="diretoria-card">
                        <div class="diretoria-image">
                            <img
                                src="<?= BASE_URL ?>/assets/img/pr_macel_2.png"
                                alt="Pastor"
                            >
                        </div>
                        <div class="diretoria-info">
                            <h3>
                                Manoel Marcelo
                            </h3>
                            <span>
                                Pastor Presidente
                            </span>
                            <div class="diretoria-line"></div>
                            <a href="#" class="diretoria-social">
                                <i class="fa-brands fa-facebook"></i>
                            </a>
                            <a href="#" class="diretoria-social">
                                <i class="fa-brands fa-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- DIRETOR 2 -->
                <div class="col">
                    <div class="diretoria-card">
                        <div class="diretoria-image">
                            <img
                                src="<?= BASE_URL ?>/assets/img/presb_gadelha.png"
                                alt="Vice-presidente"
                            >
                        </div>
                        <div class="diretoria-info">
                            <h3>
                                Presb. Gadelha
                            </h3>
                            <span>
                                Vice-presidente
                            </span>
                            <div class="diretoria-line"></div>
                            <a href="#" class="diretoria-social">
                                <i class="fa-brands fa-facebook"></i>
                            </a>
                            <a href="#" class="diretoria-social">
                                <i class="fa-brands fa-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- DIRETOR 3 -->
                <div class="col">
                    <div class="diretoria-card">
                        <div class="diretoria-image">
                            <img
                                src="<?= BASE_URL ?>/assets/img/PRA.png"
                                alt="Secretário"
                            >
                        </div>
                        <div class="diretoria-info">
                            <h3>
                                Miss. Roseane
                            </h3>
                            <span>
                                2° Secretário
                            </span>
                            <div class="diretoria-line"></div>
                            <a href="#" class="diretoria-social">
                                <i class="fa-brands fa-facebook"></i>
                            </a>
                            <a href="#" class="diretoria-social">
                                <i class="fa-brands fa-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- DIRETOR 4 -->
                <div class="col">
                    <div class="diretoria-card">
                        <div class="diretoria-image">
                            <img
                                src="<?= BASE_URL ?>/assets/img/tesou_antonia.png"
                                alt="Tesoureiro"
                            >
                        </div>
                        <div class="diretoria-info">
                            <h3>
                                Antônia
                            </h3>
                            <span>
                                Tesoureiro
                            </span>
                            <div class="diretoria-line"></div>
                            <a href="#" class="diretoria-social">
                                <i class="fa-brands fa-facebook"></i>
                            </a>
                            <a href="#" class="diretoria-social">
                                <i class="fa-brands fa-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php include '../includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="<?= BASE_URL ?>/assets/js/style.js"></script>
</body>
</html>