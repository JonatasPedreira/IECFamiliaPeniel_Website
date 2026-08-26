<?php require_once __DIR__ . '/../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ministérios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/ministerio.css">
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
    <main class="ministerios-page">
        <section class="ministerios-hero">
            <div class="container">
                <div class="ministerios-hero-content">
                    <span class="ministerios-eyebrow">
                        <i class="fa-solid fa-hands-holding-circle"></i>
                        SERVINDO COM AMOR
                    </span>
                    <h1>Ministérios</h1>
                    <div class="ministerios-hero-line"></div>
                    <p>
                        Cada ministério é uma oportunidade de servir a Deus,
                        cuidar de pessoas e fortalecer a nossa família na fé.
                    </p>
                </div>
            </div>
        </section>

        <section class="ministerios-intro">
            <div class="container">
                <div class="ministerios-section-heading text-center">
                    <span>CONHEÇA NOSSOS MINISTÉRIOS</span>
                    <h2>Dons diferentes, um só propósito</h2>
                    <div class="ministerios-section-line"></div>
                    <p>
                        Na IEC Família Peniel, servimos juntos para anunciar
                        o amor de Cristo e edificar vidas.
                    </p>
                </div>
            </div>
        </section>

        <section class="ministerios-lista">
            <div class="container">
                <article class="ministerio-card ministerio-infantil">
                    <div class="ministerio-card-icon" aria-hidden="true">
                        <i class="fa-solid fa-children"></i>
                    </div>
                    <div class="ministerio-card-content">
                        <span class="ministerio-label">MINISTÉRIO 01</span>
                        <h2>Ministério Infantil</h2>
                        <p class="ministerio-lead">
                            Um espaço de cuidado, alegria e aprendizado para
                            que cada criança conheça o amor de Deus desde cedo.
                        </p>
                        <div class="ministerio-details">
                            <div>
                                <h3><i class="fa-solid fa-heart"></i> Nossa missão</h3>
                                <p>
                                    Ensinar a Palavra de forma acolhedora e
                                    apropriada para as crianças, ajudando-as a
                                    crescer em fé, amor e comunhão.
                                </p>
                            </div>
                            <div>
                                <h3><i class="fa-solid fa-puzzle-piece"></i> O que vivemos</h3>
                                <ul>
                                    <li>Histórias e ensinamentos bíblicos.</li>
                                    <li>Louvor, oração e momentos de comunhão.</li>
                                    <li>Atividades que tornam o aprendizado significativo.</li>
                                </ul>
                            </div>
                        </div>
                        <p class="ministerio-participacao">
                            <i class="fa-solid fa-user-group"></i>
                            <strong>Como participar:</strong> famílias podem procurar a liderança
                            da igreja para conhecer o acompanhamento das crianças; quem deseja
                            servir pode conversar com a equipe do ministério.
                        </p>
                    </div>
                </article>

                <article class="ministerio-card ministerio-louvor">
                    <div class="ministerio-card-icon" aria-hidden="true">
                        <i class="fa-solid fa-music"></i>
                    </div>
                    <div class="ministerio-card-content">
                        <span class="ministerio-label">MINISTÉRIO 02</span>
                        <h2>Vida no Altar <span>(Louvor)</span></h2>
                        <p class="ministerio-lead">
                            Uma equipe dedicada a conduzir a igreja em adoração,
                            servindo com reverência, excelência e um coração rendido a Deus.
                        </p>
                        <div class="ministerio-details">
                            <div>
                                <h3><i class="fa-solid fa-heart"></i> Nossa missão</h3>
                                <p>
                                    Criar um ambiente de adoração que direcione
                                    pessoas à presença de Deus e fortaleça a
                                    comunhão da igreja.
                                </p>
                            </div>
                            <div>
                                <h3><i class="fa-solid fa-guitar"></i> Como servimos</h3>
                                <ul>
                                    <li>Louvor congregacional durante os cultos.</li>
                                    <li>Preparação em oração para cada momento de adoração.</li>
                                    <li>Desenvolvimento de dons musicais para servir à igreja.</li>
                                </ul>
                            </div>
                        </div>
                        <p class="ministerio-participacao">
                            <i class="fa-solid fa-user-group"></i>
                            <strong>Como participar:</strong> se você tem o desejo de servir
                            através da música e da adoração, procure a liderança para conhecer
                            a caminhada e os momentos de preparo da equipe.
                        </p>
                    </div>
                </article>

                <article class="ministerio-card ministerio-intercessao">
                    <div class="ministerio-card-icon" aria-hidden="true">
                        <i class="fa-solid fa-hands-praying"></i>
                    </div>
                    <div class="ministerio-card-content">
                        <span class="ministerio-label">MINISTÉRIO 03</span>
                        <h2>Intercessores em Ação</h2>
                        <p class="ministerio-lead">
                            Homens e mulheres comprometidos em buscar a Deus
                            em oração pela igreja, pelas famílias e por cada necessidade.
                        </p>
                        <div class="ministerio-details">
                            <div>
                                <h3><i class="fa-solid fa-heart"></i> Nossa missão</h3>
                                <p>
                                    Sustentar a vida da igreja em oração, com
                                    fé, discrição e dependência do Senhor em
                                    todos os momentos.
                                </p>
                            </div>
                            <div>
                                <h3><i class="fa-solid fa-list-check"></i> Pelo que oramos</h3>
                                <ul>
                                    <li>Pela liderança, pelos cultos e pelos ministérios.</li>
                                    <li>Pelas famílias, pedidos de oração e necessidades da comunidade.</li>
                                    <li>Pelos eventos e pelo avanço da missão da igreja.</li>
                                </ul>
                            </div>
                        </div>
                        <p class="ministerio-participacao">
                            <i class="fa-solid fa-user-group"></i>
                            <strong>Como participar:</strong> quem sente o chamado para interceder
                            pode procurar a liderança e fazer parte dessa rede de oração.
                        </p>
                    </div>
                </article>
            </div>
        </section>

        <section class="ministerios-final">
            <div class="container">
                <div class="ministerios-final-content">
                    <i class="fa-solid fa-church" aria-hidden="true"></i>
                    <div>
                        <h2>Há um lugar para você servir</h2>
                        <p>
                            Deus capacita cada pessoa com dons únicos. Caminhe
                            conosco, descubra como servir e faça parte do que
                            Ele está realizando em nossa igreja.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php include '../includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="<?= BASE_URL ?>/assets/js/style.js"></script>
</body>
</html>
