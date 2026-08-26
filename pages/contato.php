<?php require_once __DIR__ . '/../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contato</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/contato.css">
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
    <section class="event-hero">
        <div class="event-hero-overlay">
            <div class="container text-center">
                <h1>CONTATO</h1>
                <div class="event-hero-line"></div>
                <p>
                    Estamos à disposição para falar com você!
                </p>
            </div>
        </div>
    </section>
    <section class="info-cont">
        <div class="container">
            <div class="row info-cartao">
                <a href="#localiza" class="col card-link">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fa-solid fa-location-dot"></i>
                                Localização
                            </h5>
                            <div class="cont_line"></div>
                            <p class="card-text">
                                Rua F, 417 <br> Bairro Ancuri - Itaitinga/CE
                            </p>
                        </div>
                    </div>
                </a>
                <a href="#form_loc" class="col card-link">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fa-solid fa-mobile"></i>
                                Telefone
                            </h5>
                            <div class="cont_line"></div>
                            <p class="card-text">
                                +55 (85) 99223-4567
                            </p>
                        </div>
                    </div>
                </a>
                <a href="#form_loc" class="col card-link">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fa-solid fa-envelope"></i>
                                Email
                            </h5>
                            <div class="cont_line"></div>
                            <p class="card-text">
                                iecfamiliapeniel@uiecb.com
                            </p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </section>
    <section class="localizacao-section" id="localiza">
        <div class="container">
            <div class="section-title text-center mb-5">
                <h2>Onde Estamos</h2>
                <div class="section-line"></div>
                <p>
                    Encontre nossa igreja e veja como chegar até nós.
                </p>
            </div>
            <div class="row align-items-stretch g-4">
                <div class="col-12 col-lg-8">
                    <div class="mapa-container">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d995.1612871670775!2d-38.52998189941407!3d-3.886011439833261!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x7c7511747cd8845%3A0x8f199a837db6ec98!2sIgreja%20Evang%C3%A9lica%20Congregacional%20Fam%C3%ADlia%20Peniel!5e0!3m2!1spt-BR!2sbr!4v1786717393142!5m2!1spt-BR!2sbr" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    </div>
                </div>
                <div class="col-12 col-lg-4">
                    <div class="como-chegar">
                        <div class="como-chegar-icon">
                            <i class="fa-solid fa-route"></i>
                        </div>
                        <h3>Como chegar?</h3>
                        <p> 
                            Utilize o mapa para visualizar a localização
                            da nossa igreja ou abra o Google Maps para
                            traçar sua rota.
                        </p>
                        <a
                            href="https://maps.app.goo.gl/pPKKdmCdJ9ZeP1Bj9"
                            target="_blank"
                            class="btn-maps">
                            <i class="fa-solid fa-location-arrow"></i>
                            ABRIR NO GOOGLE MAPS
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="form-loc" id="form_loc">
        <div class="container">
            <div class="section-title text-center">
                <span>
                    <i class="fa-solid fa-comment-dots"></i>
                </span>
                <h1>Fale Conosco</h1>
                <div class="section-line"></div>
                <p>
                    Tem alguma dúvida ou gostaria de falar conosco?
                    Envie uma mensagem.
                </p>
            </div>
            <div class="row justify-content-center">
                <div class="col-12 col-lg-9">
                    <div class="form-card">
                        <form action="#" method="post">
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label for="nome_cont" class="form-label">
                                        Nome completo
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fa-solid fa-user"></i>
                                        </span>
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="nome_cont"
                                            name="nome"
                                            placeholder="Digite seu nome"
                                            required
                                        >
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="email_cont" class="form-label">
                                        E-mail
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fa-solid fa-envelope"></i>
                                        </span>
                                        <input
                                            type="email"
                                            class="form-control"
                                            id="email_cont"
                                            name="email"
                                            placeholder="seuemail@email.com"
                                            required
                                        >
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="telefone_cont" class="form-label">
                                        Telefone / WhatsApp
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fa-brands fa-whatsapp"></i>
                                        </span>
                                        <input
                                            type="tel"
                                            class="form-control"
                                            id="telefone_cont"
                                            name="telefone"
                                            placeholder="(85) 99999-9999"
                                        >
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="assunto_cont" class="form-label">
                                        Assunto
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fa-solid fa-list"></i>
                                        </span>
                                        <select
                                            class="form-select"
                                            id="assunto_cont"
                                            name="assunto"
                                            required
                                        >
                                            <option value="" selected disabled>
                                                Selecione um assunto
                                            </option>
                                            <option value="duvida">
                                                Dúvida
                                            </option>
                                            <option value="pedido_oracao">
                                                Pedido de oração
                                            </option>
                                            <option value="ministerios">
                                                Ministérios
                                            </option>
                                            <option value="eventos">
                                                Eventos
                                            </option>
                                            <option value="informacoes">
                                                Informações sobre a igreja
                                            </option>
                                            <option value="outro">
                                                Outro
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label for="msg_cont" class="form-label">
                                        Sua mensagem
                                    </label>
                                    <textarea
                                        class="form-control"
                                        id="msg_cont"
                                        name="mensagem"
                                        rows="6"
                                        placeholder="Digite sua mensagem..."
                                        required
                                    ></textarea>
                                </div>
                                <div class="col-12 text-center">
                                    <button
                                        type="submit"
                                        class="btn btn-enviar"
                                    >
                                        <i class="fa-solid fa-paper-plane"></i>
                                        Enviar Mensagem
                                    </button>
                                </div>
                            </div>
                        </form>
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