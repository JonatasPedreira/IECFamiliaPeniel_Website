<?php require_once __DIR__ . '/../../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMEC Doulos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/umecstyle.css">
    <link rel="icon" type="image/x-icon" href="<?= BASE_URL ?>/assets/img/umec.doulos.png">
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
    <?php include __DIR__ . '/../../includes/navbar.php'; ?>
    <main>
        <!-- =================================
             HERO
        ================================= -->
        <section class="umec-hero">
            <div class="umec-hero-overlay"></div>
            <div class="container">
                <div class="umec-hero-content">
                    <span class="umec-hero-tag">
                        <i class="fa-solid fa-users"></i>
                        UNIÃO DE MOCIDADE
                    </span>
                    <h1>
                        UMEC
                        <strong>DOULOS</strong>
                    </h1>
                    <div class="umec-hero-line"></div>
                    <p>
                        Uma geração chamada para servir.
                    </p>
                    <a
                        href="#quem-somos"
                        class="btn btn-umec-hero"
                    >
                        CONHEÇA A UMEC
                        <i class="fa-solid fa-arrow-down"></i>
                    </a>
                </div>
            </div>
        </section>
        <!-- =================================
             QUEM SOMOS
        ================================= -->
        <section
            class="umec-about"
            id="quem-somos"
        >
            <div class="container">
                <div class="row align-items-center g-5">
                    <!-- Imagem -->
                    <div class="col-12 col-lg-6">
                        <div class="umec-about-image">
                            <img
                                src="<?= BASE_URL ?>/assets/img/minhacarakk.jpeg"
                                alt="UMEC Doulos"
                            >
                            <div class="umec-image-badge">
                                <i class="fa-solid fa-cross"></i>
                                <span>
                                    UMEC DOULOS
                                </span>
                            </div>
                        </div>
                    </div>
                    <!-- Texto -->
                    <div class="col-12 col-lg-6">
                        <div class="umec-section-title text-start">
                            <span>
                                <i class="fa-solid fa-users"></i>
                            </span>
                            <h2>
                                Quem Somos
                            </h2>
                            <div class="section-line umec-line"></div>
                        </div>
                        <p class="umec-text">
                            A <strong>UMEC Doulos</strong> é o departamento
                            responsável pela mocidade da Igreja Evangélica
                            Congregacional Família Peniel.
                        </p>
                        <p class="umec-text">
                            Somos uma geração que busca crescer na fé,
                            desenvolver nossos dons, servir a Deus e
                            viver o evangelho em comunidade.
                        </p>
                        <div class="doulos-highlight">
                            <div class="doulos-highlight-icon">
                                <i class="fa-solid fa-hand-holding-heart"></i>
                            </div>
                            <div>
                                <strong>DOULOS</strong>
                                <p>
                                    Uma vida dedicada ao serviço de Deus
                                    e ao próximo.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- =================================
             NOSSA MISSÃO
        ================================= -->
        <section class="umec-missao">
            <div class="container">
                <!-- Título -->
                <div class="umec-section-title text-center">
                    <span>
                        <i class="fa-solid fa-bullseye"></i>
                    </span>
                    <h2>
                        Nossa Missão
                    </h2>
                    <div class="section-line"></div>
                    <p>
                        Crescer, servir e caminhar juntos.
                    </p>
                </div>
                <!-- Cards -->
                <div class="row g-4 mt-4">
                    <!-- Fé -->
                    <div class="col-12 col-md-4">
                        <div class="missao-card">
                            <div class="missao-icon">
                                <i class="fa-solid fa-book-bible"></i>
                            </div>
                            <h3>
                                Fé
                            </h3>
                            <p>
                                Crescer juntos no conhecimento de Deus
                                e desenvolver uma vida cristã fundamentada
                                na Palavra.
                            </p>
                        </div>
                    </div>
                    <!-- Comunhão -->
                    <div class="col-12 col-md-4">
                        <div class="missao-card">
                            <div class="missao-icon">
                                <i class="fa-solid fa-people-group"></i>
                            </div>
                            <h3>
                                Comunhão
                            </h3>
                            <p>
                                Construir amizades, fortalecer relacionamentos
                                e formar uma comunidade saudável entre os jovens.
                            </p>
                        </div>
                    </div>
                    <!-- Serviço -->
                    <div class="col-12 col-md-4">
                        <div class="missao-card">
                            <div class="missao-icon">
                                <i class="fa-solid fa-hand-holding-heart"></i>
                            </div>
                            <h3>
                                Serviço
                            </h3>
                            <p>
                                Usar nossos dons, talentos e habilidades
                                para servir a Deus, à igreja e ao próximo.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- =================================
             FRASE DE DESTAQUE
        ================================= -->
        <section class="umec-quote">
            <div class="umec-quote-overlay"></div>
            <div class="container">
                <div class="umec-quote-content">
                    <i class="fa-solid fa-quote-left"></i>
                    <h2>
                        Uma geração.
                        <br>
                        Uma missão.
                        <br>
                        Um propósito.
                    </h2>
                    <div class="umec-quote-line"></div>
                    <p>
                        Jovens vivendo para servir a Cristo.
                    </p>
                </div>
            </div>
        </section>
        <!-- =================================
             PROGRAMAÇÃO
        ================================= -->
        <section class="umec-programacao">
            <div class="container">
                <!-- Título -->
                <div class="umec-section-title text-center">
                    <span>
                        <i class="fa-solid fa-calendar-days"></i>
                    </span>
                    <h2>
                        Nossa Programação
                    </h2>
                    <div class="section-line"></div>
                    <p>
                        Confira os momentos em que a juventude se reúne.
                    </p>
                </div>
                <!-- Eventos -->
                <div class="row g-4 mt-4">
                    <!-- Encontro -->
                    <a href="<?= BASE_URL ?>/pages/event_cult.php#calendario_1" class="col-12 col-md-4 boto-prog">
                        <div class="programacao-card">
                            <div class="programacao-icon">
                                <i class="fa-solid fa-users"></i>
                            </div>
                            <span class="programacao-tag">
                                ENCONTRO
                            </span>
                            <h3>
                                Encontro Doulos
                            </h3>
                            <p>
                                Um momento de comunhão, aprendizado,
                                conversa e crescimento espiritual.
                            </p>
                            <div class="programacao-info">
                                <i class="fa-solid fa-clock"></i>
                                <span>
                                    Confira a programação
                                </span>
                            </div>
                        </div>
                    </a>
                    <!-- Culto -->
                    <a href="<?= BASE_URL ?>/pages/event_cult.php#calendario_1" class="col-12 col-md-4 boto-prog">
                        <div class="programacao-card">
                            <div class="programacao-icon">
                                <i class="fa-solid fa-church"></i>
                            </div>
                            <span class="programacao-tag">
                                CULTO
                            </span>
                            <h3>
                                Culto da Juventude
                            </h3>
                            <p>
                                Um tempo de louvor, Palavra, oração
                                e adoração junto com toda a juventude.
                            </p>
                            <div class="programacao-info">
                                <i class="fa-solid fa-calendar-days"></i>
                                <span>
                                    Confira a programação
                                </span>
                            </div>
                        </div>
                    </a>
                    <!-- Eventos -->
                    <a href="<?= BASE_URL ?>/pages/event_cult.php#proximo_events" class="col-12 col-md-4 boto-prog">
                        <div class="programacao-card">
                            <div class="programacao-icon">
                                <i class="fa-solid fa-star"></i>
                            </div>
                            <span class="programacao-tag">
                                ESPECIAL
                            </span>
                            <h3>
                                Eventos Doulos
                            </h3>
                            <p>
                                Acampamentos, congressos, confraternizações
                                e outros momentos especiais.
                            </p>
                            <div class="programacao-info">
                                <i class="fa-solid fa-arrow-right"></i>
                                <span>
                                    Confira os próximos eventos
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </section>
        <!-- =================================
             REDES SOCIAIS
        ================================= -->
        <section class="umec-social">
            <div class="container">
                <div class="umec-social-box">
                    <div class="umec-social-icon">
                        <i class="fa-brands fa-instagram"></i>
                    </div>
                    <div class="umec-social-text">
                        <span>
                            ACOMPANHE A UMEC DOULOS
                        </span>
                        <h2>
                            Fique por dentro da nossa juventude
                        </h2>
                        <p>
                            Acompanhe nossos encontros, eventos,
                            novidades e tudo o que acontece na Doulos.
                        </p>
                    </div>
                    <a
                        href="https://www.instagram.com/umecdoulos?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==&igsi=ZDNlZDc0MzIxNw=="
                        target="_blank"
                        class="btn btn-social"
                    >
                        <i class="fa-brands fa-instagram"></i>
                        INSTAGRAM
                    </a>
                </div>
            </div>
        </section>
    </main>
    <?php include __DIR__ . '/../../includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="<?= BASE_URL ?>/assets/js/style.js"></script>
</body>
</html>
