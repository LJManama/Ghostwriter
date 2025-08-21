<?php
$current_page = 'home';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STech Engenharia SU Lda - Tecnologia e Segurança</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main>
        <!-- Hero -->
        <section class="py-5" style="min-height:80vh; display:flex; align-items:center; background:linear-gradient(rgba(0,0,0,.55),rgba(0,0,0,.55)), url('assets/images/WhatsAppImage2025-02-21at05.51.50_d129def5.jpg') center/cover no-repeat; color:#fff;">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-7">
                        <span class="badge bg-danger mb-3">Segurança Tecnológica</span>
                        <h1 class="display-3 fw-bold text-white">STech Engenharia<br>SU Lda</h1>
                        <p class="lead">Empresa especializada em TI e Segurança Tecnológica, oferecendo soluções completas e inovadoras em Moçambique.</p>
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <a href="#servicos" class="btn btn-primary btn-lg">Nossos Serviços</a>
                            <a href="contato.php" class="btn btn-outline-light btn-lg">Fale Conosco</a>
                        </div>
                        <div class="mt-4 d-flex flex-wrap gap-3">
                            <span class="badge bg-success-subtle text-bg-light border border-success text-success"><i class="fa-solid fa-shield-halved me-2"></i>Segurança Avançada</span>
                            <span class="badge bg-primary-subtle text-bg-light border border-primary text-primary"><i class="fa-solid fa-user-tie me-2"></i>Equipe Especializada</span>
                            <span class="badge bg-info-subtle text-bg-light border border-info text-info"><i class="fa-solid fa-bolt me-2"></i>Soluções Rápidas</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Por que Escolher a STech? -->
        <section class="py-5 bg-light choose-us-section">
            <div class="container">
                <div class="text-center mb-4">
                    <h2 class="fw-bold">Por que Escolher a STech?</h2>
                </div>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-4">
                        <div class="why-card h-100 text-center p-4">
                            <div class="value-icon icon-soft-danger mb-3"><i class="fa-regular fa-star"></i></div>
                            <h5 class="mb-2">Qualidade Garantida</h5>
                            <p class="mb-0 text-muted">Utilizamos apenas equipamentos e tecnologias de primeira linha com garantia total.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="why-card h-100 text-center p-4">
                            <div class="value-icon icon-soft-danger mb-3"><i class="fa-regular fa-circle-check"></i></div>
                            <h5 class="mb-2">Suporte 24/7</h5>
                            <p class="mb-0 text-muted">Atendimento disponível todos os dias para emergências e suporte técnico.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="why-card h-100 text-center p-4">
                            <div class="value-icon icon-soft-danger mb-3"><i class="fa-solid fa-shield"></i></div>
                            <h5 class="mb-2">Segurança Total</h5>
                            <p class="mb-0 text-muted">Todos os nossos serviços seguem os mais altos padrões de segurança.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Métricas -->
        <section class="py-5 bg-light">
            <div class="container">
                <div class="row g-4 text-center">
                    <div class="col-6 col-md-3">
                        <div class="card shadow-sm metric-card">
                            <div class="card-body">
                                <div class="metric-icon icon-soft-danger mb-3"><i class="fa-regular fa-clock"></i></div>
                                <h3 class="text-primary mb-0">+1</h3>
                                <small class="text-muted">Anos de Experiência</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="card shadow-sm metric-card">
                            <div class="card-body">
                                <div class="metric-icon icon-soft-danger mb-3"><i class="fa-regular fa-circle-check"></i></div>
                                <h3 class="text-primary mb-0">+100</h3>
                                <small class="text-muted">Projetos Concluídos</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="card shadow-sm metric-card">
                            <div class="card-body">
                                <div class="metric-icon icon-soft-danger mb-3"><i class="fa-regular fa-star"></i></div>
                                <h3 class="text-primary mb-0">+50</h3>
                                <small class="text-muted">Clientes Satisfeitos</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="card shadow-sm metric-card">
                            <div class="card-body">
                                <div class="metric-icon icon-soft-danger mb-3"><i class="fa-solid fa-chart-line"></i></div>
                                <h3 class="text-primary mb-0">24/7</h3>
                                <small class="text-muted">Suporte Disponível</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sobre / Missão & Visão -->
        <section class="py-5">
            <div class="container">
                <div class="text-center mb-5">
                    <span class="badge bg-light text-primary border">Quem Somos</span>
                    <h2 class="display-6 mt-2">Sobre a <span class="text-danger">STech Engenharia SU Lda</span></h2>
                    <p class="lead text-muted mb-0">Tecnologia de Confiança para Moçambique</p>
                </div>
                <div class="row align-items-stretch g-4">
                    <div class="col-lg-6">
                        <p>Somos uma empresa moçambicana especializada em Tecnologia da Informação e Segurança Tecnológica, comprometida em oferecer soluções inovadoras e personalizadas.</p>
                        <p>Desde sistemas de segurança CCTV até desenvolvimento de aplicações web e mobile, nossa missão é fornecer tecnologia que impulsiona o crescimento dos nossos clientes.</p>
                        <div class="d-flex gap-3 mt-4">
                            <a href="servicos.php" class="btn btn-primary">Nossos Serviços</a>
                            <a href="contato.php" class="btn btn-outline-primary">Fale Conosco</a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="row g-4">
                            <div class="col-12">
                                <div class="card h-100 shadow-sm">
                                    <div class="card-body">
                                        <h5 class="mb-2">Nossa Missão</h5>
                                        <p class="mb-0">Fornecer soluções tecnológicas inovadoras e seguras que impulsionem o crescimento e a competitividade das empresas moçambicanas.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="card h-100 shadow-sm">
                                    <div class="card-body">
                                        <h5 class="mb-2">Nossa Visão</h5>
                                        <p class="mb-0">Ser referência em TI e segurança tecnológica em Moçambique, reconhecida pela excelência e confiança dos nossos clientes.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Valores -->
        <section class="py-5 bg-light">
            <div class="container">
                <div class="text-center mb-5">
                    <h2>Nossos Valores</h2>
                    <p class="text-muted">Os princípios que guiam nossa atuação</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h5 class="mb-2 d-flex align-items-center gap-2">
                                    <span class="value-icon icon-soft-danger"><i class="fa-solid fa-shield"></i></span>
                                    <span>Segurança Primeiro</span>
                                </h5>
                                <p class="mb-0">Proteção de dados e sistemas acima de tudo.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h5 class="mb-2 d-flex align-items-center gap-2">
                                    <span class="value-icon icon-soft-danger"><i class="fa-solid fa-user-group"></i></span>
                                    <span>Equipe Especializada</span>
                                </h5>
                                <p class="mb-0">Profissionais certificados e experientes.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h5 class="mb-2 d-flex align-items-center gap-2">
                                    <span class="value-icon icon-soft-danger"><i class="fa-solid fa-medal"></i></span>
                                    <span>Qualidade Garantida</span>
                                </h5>
                                <p class="mb-0">Excelência em cada projeto e serviço.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h5 class="mb-2 d-flex align-items-center gap-2">
                                    <span class="value-icon icon-soft-danger"><i class="fa-solid fa-bullseye"></i></span>
                                    <span>Foco no Cliente</span>
                                </h5>
                                <p class="mb-0">Soluções sob medida para cada necessidade.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Serviços (cards ricos do mockup) -->
        <section id="servicos" class="py-5">
            <div class="container">
                <div class="text-center mb-4">
                    <span class="badge rounded-pill bg-light text-primary border service-section-pill">Nossos Serviços</span>
                    <h2 class="display-6 fw-bold mt-3">Soluções Completas em <span class="gradient-text">Tecnologia</span></h2>
                </div>
                <div class="row g-4">
                    <!-- Segurança Tecnológica -->
                    <div class="col-md-6 col-lg-4">
                        <div class="service-pro h-100">
                            <div class="service-badge bg-danger-subtle text-danger">Mais Popular</div>
                            <div class="icon-wrap gradient"><i class="fa-solid fa-shield"></i></div>
                            <h4 class="service-title">Segurança Tecnológica</h4>
                            <p class="service-desc">Sistemas CCTV, alarmes, controle de acesso e monitoramento 24/7.</p>
                            <ul class="service-list">
                                <li><i class="fa-solid fa-check text-success"></i> CCTV HD/4K</li>
                                <li><i class="fa-solid fa-check text-success"></i> Alarmes inteligentes</li>
                                <li><i class="fa-solid fa-check text-success"></i> Controle biométrico</li>
                                <li><i class="fa-solid fa-check text-success"></i> Monitoramento remoto</li>
                            </ul>
                            <div class="service-meta">
                                <div class="metric"><strong>1000+</strong><span> Câmeras</span></div>
                                <div class="metric"><strong>100+</strong><span> Locais</span></div>
                            </div>
                            <a href="contato.php#orcamento" class="btn btn-light w-100">Saiba Mais <i class="fa-solid fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>

                    <!-- Desenvolvimento Web/Mobile -->
                    <div class="col-md-6 col-lg-4">
                        <div class="service-pro h-100">
                            <div class="service-badge bg-primary-subtle text-primary">Inovação</div>
                            <div class="icon-wrap gradient"><i class="fa-solid fa-code"></i></div>
                            <h4 class="service-title">Desenvolvimento Web/Mobile</h4>
                            <p class="service-desc">Sites modernos e apps personalizados com tecnologia de ponta.</p>
                            <ul class="service-list">
                                <li><i class="fa-solid fa-check text-success"></i> Sites responsivos</li>
                                <li><i class="fa-solid fa-check text-success"></i> Apps iOS/Android</li>
                                <li><i class="fa-solid fa-check text-success"></i> E‑commerce</li>
                                <li><i class="fa-solid fa-check text-success"></i> Integrações API</li>
                            </ul>
                            <div class="service-meta">
                                <div class="metric"><strong>150+</strong><span> Projetos</span></div>
                                <div class="metric"><strong>1+ anos</strong><span> Experiência</span></div>
                            </div>
                            <a href="contato.php#orcamento" class="btn btn-light w-100">Saiba Mais <i class="fa-solid fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>

                    <!-- Redes e Sistemas -->
                    <div class="col-md-6 col-lg-4">
                        <div class="service-pro h-100">
                            <div class="service-badge bg-success-subtle text-success">Essencial</div>
                            <div class="icon-wrap gradient"><i class="fa-solid fa-network-wired"></i></div>
                            <h4 class="service-title">Redes e Sistemas</h4>
                            <p class="service-desc">Infraestrutura de TI, servidores, Wi‑Fi empresarial e backup.</p>
                            <ul class="service-list">
                                <li><i class="fa-solid fa-check text-success"></i> Redes corporativas</li>
                                <li><i class="fa-solid fa-check text-success"></i> Servidores</li>
                                <li><i class="fa-solid fa-check text-success"></i> Wi‑Fi empresarial</li>
                                <li><i class="fa-solid fa-check text-success"></i> Backup em nuvem</li>
                            </ul>
                            <div class="service-meta">
                                <div class="metric"><strong>200+</strong><span> Projetos</span></div>
                                <div class="metric"><strong>1+ anos</strong><span> Experiência</span></div>
                            </div>
                            <a href="contato.php#orcamento" class="btn btn-light w-100">Saiba Mais <i class="fa-solid fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>

                    <!-- Manutenção de Equipamentos -->
                    <div class="col-md-6 col-lg-4">
                        <div class="service-pro h-100">
                            <div class="service-badge bg-warning-subtle text-warning">Suporte 24/7</div>
                            <div class="icon-wrap gradient"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                            <h4 class="service-title">Manutenção de Equipamentos</h4>
                            <p class="service-desc">Preventiva e corretiva de equipamentos tecnológicos.</p>
                            <ul class="service-list">
                                <li><i class="fa-solid fa-check text-success"></i> Manutenção preventiva</li>
                                <li><i class="fa-solid fa-check text-success"></i> Reparo de hardware</li>
                                <li><i class="fa-solid fa-check text-success"></i> Limpeza técnica</li>
                                <li><i class="fa-solid fa-check text-success"></i> Suporte on‑site</li>
                            </ul>
                            <div class="service-meta">
                                <div class="metric"><strong>200+</strong><span> Projetos</span></div>
                                <div class="metric"><strong>1+ anos</strong><span> Experiência</span></div>
                            </div>
                            <a href="contato.php#orcamento" class="btn btn-light w-100">Saiba Mais <i class="fa-solid fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>

                    <!-- Design Gráfico -->
                    <div class="col-md-6 col-lg-4">
                        <div class="service-pro h-100">
                            <div class="service-badge bg-info-subtle text-info">Criativo</div>
                            <div class="icon-wrap gradient"><i class="fa-solid fa-pen-ruler"></i></div>
                            <h4 class="service-title">Design Gráfico</h4>
                            <p class="service-desc">Identidade visual, material gráfico e design digital.</p>
                            <ul class="service-list">
                                <li><i class="fa-solid fa-check text-success"></i> Logotipos</li>
                                <li><i class="fa-solid fa-check text-success"></i> Identidade visual</li>
                                <li><i class="fa-solid fa-check text-success"></i> Material gráfico</li>
                                <li><i class="fa-solid fa-check text-success"></i> Design digital</li>
                            </ul>
                            <div class="service-meta">
                                <div class="metric"><strong>150+</strong><span> Projetos</span></div>
                                <div class="metric"><strong>1+ anos</strong><span> Experiência</span></div>
                            </div>
                            <a href="contato.php#orcamento" class="btn btn-light w-100">Saiba Mais <i class="fa-solid fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>

                    <!-- Contratos de Manutenção -->
                    <div class="col-md-6 col-lg-4">
                        <div class="service-pro h-100">
                            <div class="service-badge bg-secondary-subtle text-secondary">Empresarial</div>
                            <div class="icon-wrap gradient"><i class="fa-solid fa-file-contract"></i></div>
                            <h4 class="service-title">Contratos de Manutenção</h4>
                            <p class="service-desc">Planos de suporte técnico com SLA e relatórios.</p>
                            <ul class="service-list">
                                <li><i class="fa-solid fa-check text-success"></i> Suporte mensal</li>
                                <li><i class="fa-solid fa-check text-success"></i> Manutenção programada</li>
                                <li><i class="fa-solid fa-check text-success"></i> Atendimento prioritário</li>
                                <li><i class="fa-solid fa-check text-success"></i> Relatórios técnicos</li>
                            </ul>
                            <div class="service-meta">
                                <div class="metric"><strong>30+</strong><span> Projetos</span></div>
                                <div class="metric"><strong>1+ anos</strong><span> Experiência</span></div>
                            </div>
                            <a href="contato.php#orcamento" class="btn btn-light w-100">Saiba Mais <i class="fa-solid fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Personalizada -->
        <section class="py-5">
            <div class="container">
                <div class="p-5 rounded-4" style="background: linear-gradient(90deg, #2b6ef5, #e21b1b); color:#fff;">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <h3 class="mb-2">Precisa de uma Solução Personalizada?</h3>
                            <p class="mb-0">Nossa equipe está pronta para desenvolver a solução perfeita para suas necessidades.</p>
                        </div>
                        <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                            <a href="https://wa.me/258879390756" target="_blank" class="btn btn-light me-2"><i class="fa-brands fa-whatsapp me-1"></i> WhatsApp</a>
                            <a href="contato.php" class="btn btn-outline-light">Solicitar Orçamento</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
