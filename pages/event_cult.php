<?php require_once __DIR__ . '/../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cultos e eventos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/eventstyle.css">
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
            <h1>EVENTOS E CULTOS</h1>
            <div class="event-hero-line"></div>
                <p>
                    Nossa programação e agenda
                </p>
            </div>
        </div>
    </section>
    <!-- ================================
     NOSSOS CULTOS
    ================================= -->
    <section class="cultos-section" id="cultos_event">
        <div class="container">
            <!-- Título da seção -->
            <div class="section-title text-center">
                <span class="section-icon">
                    <i class="fa-solid fa-church"></i>
                </span>
                <h2>Nossos Cultos</h2>
                <div class="section-line"></div>
                <p>
                    Confira os dias, horários e programações
                </p>
            </div>
            <!-- Cards dos cultos -->
            <div class="row justify-content-center g-4">
                <!-- Domingo -->
                <div class="col-12 col-md-4">
                    <div class="culto-card">
                        <div class="culto-icon">
                            <i class="fa-solid fa-church"></i>
                        </div>
                        <div class="culto-content">
                            <span class="culto-dia">
                                DOMINGO
                            </span>
                            <h3>Culto de Adoração</h3>
                            <div class="culto-info">
                                <i class="fa-regular fa-clock"></i>
                                <span>19:30</span>
                            </div>
                            <div class="culto-info">
                                <i class="fa-solid fa-location-dot"></i>
                                <span>IEC Família Peniel</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Terça -->
                <div class="col-12 col-md-4">
                    <div class="culto-card">
                        <div class="culto-icon">
                            <i class="fa-solid fa-book-bible"></i>
                        </div>
                        <div class="culto-content">
                            <span class="culto-dia">
                                TERÇA-FEIRA
                            </span>
                            <h3>Culto de Ensino</h3>
                            <div class="culto-info">
                                <i class="fa-regular fa-clock"></i>
                                <span>19:30</span>
                            </div>
                            <div class="culto-info">
                                <i class="fa-solid fa-location-dot"></i>
                                <span>IEC Família Peniel</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Quinta -->
                <div class="col-12 col-md-4">
                    <div class="culto-card">
                        <div class="culto-icon">
                            <i class="fa-solid fa-hands-praying"></i>
                        </div>
                        <div class="culto-content">
                            <span class="culto-dia">
                                QUINTA-FEIRA
                            </span>
                            <h3>Culto de Oração</h3>
                            <div class="culto-info">
                                <i class="fa-regular fa-clock"></i>
                                <span>19:30</span>
                            </div>
                            <div class="culto-info">
                                <i class="fa-solid fa-location-dot"></i>
                                <span>IEC Família Peniel</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- =================================
        PRÓXIMOS EVENTOS
    ================================= -->
    <section class="eventos-section" id="proximo_events">
        <div class="container">
            <!-- Título -->
            <div class="section-title text-center">
                <span class="section-icon">
                    <i class="fa-solid fa-calendar-days"></i>
                </span>
                <h2>Próximos Eventos</h2>
                <div class="section-line"></div>
                <p>
                    Confira os próximos momentos especiais
                    da nossa igreja.
                </p>
            </div>
            <!-- Eventos -->
            <div class="row justify-content-center g-4">
                <!-- EVENTO 1 -->
                <div class="col-12 col-md-6 col-lg-4">
                    <article class="evento-card">
                        <!-- Data -->
                        <div class="evento-data">
                            <span class="evento-dia">
                                15
                            </span>
                            <span class="evento-mes">
                                AGO
                            </span>
                        </div>
                        <!-- Conteúdo -->
                        <div class="evento-conteudo">
                            <span class="evento-categoria">
                                CONFERÊNCIA
                            </span>
                            <h3>
                                Conferência de Avivamento
                            </h3>
                            <p>
                                Uma noite especial de louvor,
                                palavra, comunhão e adoração.
                            </p>
                            <div class="evento-info">
                                <div>
                                    <i class="fa-regular fa-clock"></i>
                                    <span>19:00</span>
                                </div>
                                <div>
                                    <i class="fa-solid fa-location-dot"></i>
                                    <span>Igreja Família Peniel</span>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
                <!-- EVENTO 2 -->
                <div class="col-12 col-md-6 col-lg-4">
                    <article class="evento-card">
                        <div class="evento-data">
                            <span class="evento-dia">
                                22
                            </span>
                            <span class="evento-mes">
                                AGO
                            </span>
                        </div>
                        <div class="evento-conteudo">
                            <span class="evento-categoria">
                                SEMINÁRIO
                            </span>
                            <h3>
                                Seminário da Família
                            </h3>
                            <p>
                                Um momento dedicado à edificação,
                                aprendizado e comunhão das famílias.
                            </p>
                            <div class="evento-info">
                                <div>
                                    <i class="fa-regular fa-clock"></i>
                                    <span>18:00</span>
                                </div>
                                <div>
                                    <i class="fa-solid fa-location-dot"></i>
                                    <span>Igreja Família Peniel</span>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
                <!-- EVENTO 3 -->
                <div class="col-12 col-md-6 col-lg-4">
                    <article class="evento-card">
                        <div class="evento-data">
                            <span class="evento-dia">
                                29
                            </span>
                            <span class="evento-mes">
                                AGO
                            </span>
                        </div>
                        <div class="evento-conteudo">
                            <span class="evento-categoria">
                                ENCONTRO
                            </span>
                            <h3>
                                Encontro de Jovens
                            </h3>
                            <p>
                                Uma noite de comunhão, louvor,
                                palavra e fortalecimento da fé.
                            </p>
                            <div class="evento-info">
                                <div>
                                    <i class="fa-regular fa-clock"></i>
                                    <span>19:00</span>
                                </div>
                                <div>
                                    <i class="fa-solid fa-location-dot"></i>
                                    <span>Igreja Família Peniel</span>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>
    <!-- =================================
        CALENDÁRIO
    ================================= -->
    <section class="calendario-section" id="calendario_1">
        <div class="container">
            <!-- Título -->
            <div class="section-title text-center">
                <span class="section-icon">
                    <i class="fa-solid fa-calendar"></i>
                </span>
                <h2>Calendário da Igreja</h2>
                <div class="section-line"></div>
                <p>
                    Acompanhe nossa programação e os próximos
                    momentos da Igreja Família Peniel.
                </p>
            </div>
            <!-- Calendário -->
            <div class="calendario-container">
                <!-- Cabeçalho -->
                <div class="calendario-header">
                    <button class="calendario-btn">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    <h3>Agosto 2026</h3>
                    <button class="calendario-btn">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
                <!-- Dias da semana -->
                <div class="calendario-semana">
                    <span>DOM</span>
                    <span>SEG</span>
                    <span>TER</span>
                    <span>QUA</span>
                    <span>QUI</span>
                    <span>SEX</span>
                    <span>SÁB</span>
                </div>
                <!-- Dias -->
                <div class="calendario-dias">
                    <!-- Semana -->
                    <div class="dia vazio"></div>
                    <div class="dia vazio"></div>
                    <div class="dia vazio"></div>
                    <div class="dia vazio"></div>
                    <div class="dia vazio"></div>
                    <div class="dia vazio"></div>
                    <div class="dia culto">
                        <span>1</span>
                        <small>Culto</small>
                    </div>
                    <!-- Semana -->
                    <div class="dia culto">
                        <span>2</span>
                        <small>Culto</small>
                    </div>
                    <div class="dia">
                        <span>3</span>
                    </div>
                    <div class="dia culto">
                        <span>4</span>
                        <small>Culto</small>
                    </div>
                    <div class="dia">
                        <span>5</span>
                    </div>
                    <div class="dia culto">
                        <span>6</span>
                        <small>Culto</small>
                    </div>
                    <div class="dia">
                        <span>7</span>
                    </div>
                    <div class="dia">
                        <span>8</span>
                    </div>
                    <!-- Semana -->
                    <div class="dia culto">
                        <span>9</span>
                        <small>Culto</small>
                    </div>
                    <div class="dia">
                        <span>10</span>
                    </div>
                    <div class="dia culto">
                        <span>11</span>
                        <small>Culto</small>
                    </div>
                    <div class="dia">
                        <span>12</span>
                    </div>
                    <div class="dia culto">
                        <span>13</span>
                        <small>Culto</small>
                    </div>
                    <div class="dia">
                        <span>14</span>
                    </div>
                    <div class="dia evento">
                        <span>15</span>
                        <small>Evento</small>
                    </div>
                    <!-- Semana -->
                    <div class="dia culto">
                        <span>16</span>
                        <small>Culto</small>
                    </div>
                    <div class="dia">
                        <span>17</span>
                    </div>
                    <div class="dia culto">
                        <span>18</span>
                        <small>Culto</small>
                    </div>
                    <div class="dia">
                        <span>19</span>
                    </div>
                    <div class="dia culto">
                        <span>20</span>
                        <small>Culto</small>
                    </div>
                    <div class="dia">
                        <span>21</span>
                    </div>
                    <div class="dia evento">
                        <span>22</span>
                        <small>Evento</small>
                    </div>
                    <!-- Semana -->
                    <div class="dia culto">
                        <span>23</span>
                        <small>Culto</small>
                    </div>
                    <div class="dia">
                        <span>24</span>
                    </div>
                    <div class="dia culto">
                        <span>25</span>
                        <small>Culto</small>
                    </div>
                    <div class="dia">
                        <span>26</span>
                    </div>
                    <div class="dia culto">
                        <span>27</span>
                        <small>Culto</small>
                    </div>
                    <div class="dia">
                        <span>28</span>
                    </div>
                    <div class="dia evento">
                        <span>29</span>
                        <small>Evento</small>
                    </div>
                    <!-- Semana -->
                    <div class="dia culto">
                        <span>30</span>
                        <small>Culto</small>
                    </div>
                    <div class="dia">
                        <span>31</span>
                    </div>
                </div>
                <!-- Legenda -->
                <div class="calendario-legenda">
                    <div>
                        <span class="legenda-culto"></span>
                        Culto
                    </div>
                    <div>
                        <span class="legenda-evento"></span>
                        Evento
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php include '../includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="<?= BASE_URL ?>/assets/js/style.js"></script>
</body>
</body>
</html>