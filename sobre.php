<?php
$current_page = 'about';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quem Somos - STech Engenharia SU Lda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main>
        <!-- Page Header -->
        <section class="page-header bg-primary text-white py-5">
            <div class="container">
                <h1 class="display-4">Quem Somos</h1>
                <p class="lead">Tecnologia de Confiança para Moçambique</p>
            </div>
        </section>

        <!-- About Content (layout conforme mockup) -->
        <section class="py-5 about-section">
            <div class="container">
                <div class="row g-4 align-items-start">
                    <!-- Coluna Esquerda: Texto e CTAs -->
                    <div class="col-lg-7">
                        <h2 class="display-5 fw-bold mb-4">
                            Tecnologia de Confiança para <span class="text-danger">Moçambique</span>
                        </h2>
                        <p>A STech Engenharia SU Lda nasceu com o objetivo de democratizar o acesso à tecnologia de qualidade em Moçambique, oferecendo serviços especializados em segurança tecnológica e desenvolvimento de sistemas.</p>
                        <p>Nossa equipe combina experiência técnica com conhecimento profundo do mercado local, garantindo soluções que verdadeiramente atendem às necessidades específicas de empresas moçambicanas.</p>
                        <p>Desde sistemas de segurança CCTV até desenvolvimento de aplicações web e mobile, nossa missão é fornecer tecnologia que impulsiona o crescimento dos nossos clientes.</p>
                        <div class="d-flex gap-3 mt-4">
                            <a href="servicos.php" class="btn btn-danger">Nossos Serviços</a>
                            <a href="contato.php" class="btn btn-outline-secondary">Fale Conosco</a>
                        </div>
                    </div>

                    <!-- Coluna Direita: Cartões Missão e Visão -->
                    <div class="col-lg-5">
                        <div class="accent-card accent-red mb-4 shadow-sm bg-white rounded-3 p-4">
                            <h4 class="mb-2">Nossa Missão</h4>
                            <p class="mb-0">Fornecer soluções tecnológicas inovadoras e seguras que impulsionem o crescimento e a competitividade das empresas moçambicanas, contribuindo para o desenvolvimento tecnológico do país.</p>
                        </div>
                        <div class="accent-card accent-blue shadow-sm bg-white rounded-3 p-4">
                            <h4 class="mb-2">Nossa Visão</h4>
                            <p class="mb-0">Ser a empresa líder em tecnologia da informação e segurança tecnológica em Moçambique, reconhecida pela excelência dos nossos serviços e pela confiança dos nossos clientes.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Nossos Valores -->
        <section class="py-5 bg-light">
            <div class="container">
                <div class="row mb-4">
                    <div class="col-lg-8">
                        <h3 class="fw-bold">Nossos Valores</h3>
                        <p class="mb-0">Os princípios que guiam nossa atuação diária e a relação com nossos clientes.</p>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="accent-card accent-red bg-white rounded-3 p-4 h-100">
                            <h5 class="mb-2">Segurança Primeiro</h5>
                            <p class="mb-0">Soluções desenhadas com foco em proteção e confiabilidade.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="accent-card accent-blue bg-white rounded-3 p-4 h-100">
                            <h5 class="mb-2">Qualidade</h5>
                            <p class="mb-0">Padrões elevados em processos, entrega e suporte.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="accent-card accent-blue bg-white rounded-3 p-4 h-100">
                            <h5 class="mb-2">Equipa Especializada</h5>
                            <p class="mb-0">Profissionais experientes e atualizados com o mercado.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="accent-card accent-red bg-white rounded-3 p-4 h-100">
                            <h5 class="mb-2">Foco no Cliente</h5>
                            <p class="mb-0">Entendimento profundo das necessidades de cada negócio.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team Section -->
        <section class="py-5 bg-light">
            <div class="container">
                <div class="text-center mb-5">
                    <h2>Nossa Equipe</h2>
                    <p class="lead">Conheça os profissionais que fazem a diferença</p>
                </div>
                <div class="row">
                    <!-- Team Member 1 -->
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <img src="assets/images/team1.jpg" class="card-img-top" alt="Membro da Equipe">
                            <div class="card-body text-center">
                                <h5 class="card-title">Nome do Colaborador</h5>
                                <p class="text-muted">Cargo</p>
                                <p class="card-text">Breve descrição do profissional e suas principais habilidades.</p>
                            </div>
                        </div>
                    </div>
                    <!-- Add more team members as needed -->
                </div>
            </div>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
