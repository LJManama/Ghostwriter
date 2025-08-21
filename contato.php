<?php
$current_page = 'contact';

// Process form submission
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic form validation
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $company = trim($_POST['company'] ?? '');
    $service_type = trim($_POST['service_type'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Validate inputs
    $errors = [];

    if (empty($name)) {
        $errors[] = 'Por favor, insira seu nome.';
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Por favor, insira um e-mail válido.';
    }

    if (empty($message)) {
        $errors[] = 'Por favor, insira sua mensagem.';
    }

    if (empty($errors)) {
        // Load SMTP config
        $configPath = __DIR__ . '/includes/mail_config.php';
        if (!file_exists($configPath)) {
            $error_message = 'Configuração de e-mail ausente. Por favor, crie includes/mail_config.php.';
        } else {
            $cfg = include $configPath;

            // Load PHPMailer: try Composer autoload first, then manual include as fallback
            $autoload = __DIR__ . '/vendor/autoload.php';
            $manualBase = __DIR__ . '/includes/phpmailer/src';
            if (file_exists($autoload)) {
                require_once $autoload;
            } elseif (file_exists($manualBase . '/PHPMailer.php') && file_exists($manualBase . '/SMTP.php') && file_exists($manualBase . '/Exception.php')) {
                require_once $manualBase . '/PHPMailer.php';
                require_once $manualBase . '/SMTP.php';
                require_once $manualBase . '/Exception.php';
            } else {
                $error_message = 'Dependência ausente: instale via Composer (composer require phpmailer/phpmailer) ou coloque os arquivos em includes/phpmailer/src (PHPMailer.php, SMTP.php, Exception.php).';
            }

            if (empty($error_message)) {
                try {
                    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
                    // Server settings
                    $mail->isSMTP();
                    $mail->Host = $cfg['host'];
                    $mail->SMTPAuth = true;
                    $mail->Username = $cfg['username'];
                    $mail->Password = $cfg['password'];
                    $mail->SMTPSecure = $cfg['encryption']; // 'tls' or 'ssl'
                    $mail->Port = (int)$cfg['port'];

                    // From / To
                    $fromEmail = $cfg['from_email'] ?: $cfg['username'];
                    $fromName = $cfg['from_name'] ?: 'Website';
                    $toEmail = $cfg['to_email'] ?: $cfg['username'];
                    $mail->setFrom($fromEmail, $fromName);
                    $mail->addAddress($toEmail);
                    // Reply-To to the user's email
                    if ($email) { $mail->addReplyTo($email, $name ?: $email); }

                    // Content
                    $subject_final = ($subject ?: 'Contato via site') . ($service_type ? ' - ' . $service_type : '');
                    $mail->Subject = $subject_final;

                    $body_lines = [
                        'Você recebeu uma nova mensagem do formulário de contato do site:',
                        '',
                        'Nome: ' . $name,
                        'E-mail: ' . $email,
                        'Telefone: ' . $phone,
                        'Empresa: ' . ($company ?: '—'),
                        'Serviço: ' . ($service_type ?: '—'),
                        '',
                        'Mensagem:',
                        $message,
                    ];
                    $plainBody = implode("\r\n", $body_lines);

                    // Optional: send as plain text
                    $mail->isHTML(false);
                    $mail->Body = $plainBody;

                    $mail->send();
                    $success_message = 'Mensagem enviada com sucesso! Entraremos em contato em breve.';
                    // Reset form fields
                    $name = $email = $phone = $subject = $message = '';
                } catch (\PHPMailer\PHPMailer\Exception $e) {
                    $error_message = 'Falha no envio por SMTP: ' . $e->getMessage();
                } catch (\Exception $e) {
                    $error_message = 'Erro inesperado no envio: ' . $e->getMessage();
                }
            }
        }
    } else {
        $error_message = implode('<br>', $errors);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contato - STech Engenharia SU Lda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main>
        <!-- Hero Orçamento -->
        <section class="contact-hero py-5 bg-light">
            <div class="container text-center">
                <a href="#orcamento" class="btn btn-outline-danger btn-sm contact-badge mb-3">Entre em Contato</a>
                <h1 class="display-5 fw-bold mb-2">Vamos Conversar Sobre</h1>
                <h1 class="display-5 fw-bold mb-3"><span class="title-highlight">Seu Projeto</span></h1>
                <p class="lead text-muted mb-0">Estamos prontos para atender suas necessidades em tecnologia da informação e segurança em Moçambique. Entre em contato conosco!</p>
            </div>
        </section>

        <!-- Seção Orçamento -->
        <section class="py-5">
            <div class="container">
                <div class="row g-4">
                    <!-- Coluna Esquerda: Cartões de contato -->
                    <div class="col-lg-4">
                        <div class="d-flex flex-column gap-4">
                            <div class="contact-aside-card p-4">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="aside-icon"><i class="fa-solid fa-phone"></i></div>
                                    <div>
                                        <h5 class="mb-1">Telefone</h5>
                                        <div class="text-muted small">+258 84 239 0756</div>
                                        <a href="tel:+258842390756" class="btn btn-outline-danger btn-sm mt-3">Ligar Agora</a>
                                    </div>
                                </div>
                            </div>
                            <div class="contact-aside-card p-4">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="aside-icon"><i class="fa-regular fa-envelope"></i></div>
                                    <div>
                                        <h5 class="mb-1">E-mail</h5>
                                        <div class="text-muted small">info@stecheng.co.mz</div>
                                        <a href="mailto:info@stecheng.co.mz" class="btn btn-outline-danger btn-sm mt-3">Enviar E-mail</a>
                                    </div>
                                </div>
                            </div>
                            <div class="contact-aside-card p-4">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="aside-icon"><i class="fa-solid fa-location-dot"></i></div>
                                    <div>
                                        <h5 class="mb-1">Endereço</h5>
                                        <div class="text-muted small">Estrada Nacional Nr 7<br>Bairro Azul, Cidade de Tete<br>Província de Tete, Moçambique</div>
                                        <a href="#mapa" class="btn btn-outline-danger btn-sm mt-3">Ver Localização</a>
                                    </div>
                                </div>
                            </div>
                            <div class="contact-aside-card p-4">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="aside-icon"><i class="fa-regular fa-clock"></i></div>
                                    <div>
                                        <h5 class="mb-1">Horário</h5>
                                        <div class="text-muted small">Seg a Sex: 7h30 às 17h<br>Sábado: 8h às 12h<br>Domingo: Fechado</div>
                                        <a href="#orcamento" class="btn btn-outline-danger btn-sm mt-3">Agendar Visita</a>
                                    </div>
                                </div>
                            </div>
                            <div class="contact-aside-card p-4 gradient-card">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="aside-icon soft"><i class="fa-solid fa-share-nodes"></i></div>
                                    <div>
                                        <h5 class="mb-1">Redes Sociais</h5>
                                        <div class="text-white-50 small mb-2">Siga-nos para novidades e dicas tecnológicas</div>
                                        <div class="d-flex gap-2">
                                            <a href="https://wa.me/258879390756" target="_blank" class="btn btn-light btn-sm"><i class="fa-brands fa-whatsapp"></i></a>
                                            <a href="https://www.facebook.com/Stech.Engenharia/" target="_blank" rel="noopener" class="btn btn-light btn-sm"><i class="fa-brands fa-facebook-f"></i></a>
                                            <a href="#" class="btn btn-light btn-sm"><i class="fa-brands fa-instagram"></i></a>
                                            <a href="https://mz.linkedin.com/company/stech-engenharia" target="_blank" rel="noopener" class="btn btn-light btn-sm"><i class="fa-brands fa-linkedin-in"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Coluna Direita: Formulário -->
                    <div class="col-lg-8">
                        <span id="orcamento"></span>
                        <div class="contact-form-card p-4 p-md-5">
                            <h3 class="mb-1">Solicite um Orçamento</h3>
                            <p class="text-muted mb-4">Preencha o formulário e nossa equipe entrará em contato rapidamente</p>

                            <?php if ($success_message): ?>
                                <div class="alert alert-success"><?php echo $success_message; ?></div>
                            <?php endif; ?>

                            <?php if ($error_message): ?>
                                <div class="alert alert-danger"><?php echo $error_message; ?></div>
                            <?php endif; ?>

                            <form action="contato.php" method="POST" id="contactForm">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label">Nome Completo *</label>
                                        <input type="text" class="form-control" id="name" name="name" required value="<?php echo htmlspecialchars($name ?? ''); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="email" class="form-label">E-mail *</label>
                                        <input type="email" class="form-control" id="email" name="email" required value="<?php echo htmlspecialchars($email ?? ''); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phone" class="form-label">Telefone *</label>
                                        <input type="tel" class="form-control" id="phone" name="phone" placeholder="84 239 0756" inputmode="tel" value="<?php echo htmlspecialchars($phone ?? ''); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="company" class="form-label">Empresa</label>
                                        <input type="text" class="form-control" id="company" name="company" placeholder="Nome da empresa (opcional)">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="service_type" class="form-label">Tipo de Serviço *</label>
                                        <select id="service_type" name="service_type" class="form-select">
                                            <option value="" selected disabled>Selecione o serviço desejado</option>
                                            <option>Segurança Tecnológica (CCTV, Alarmes)</option>
                                            <option>Desenvolvimento Web/Mobile</option>
                                            <option>Redes e Sistemas</option>
                                            <option>Manutenção de Equipamentos</option>
                                            <option>Design Gráfico</option>
                                            <option>Contrato de Manutenção</option>
                                            <option>Outro</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="subject" class="form-label">Assunto</label>
                                        <input type="text" class="form-control" id="subject" name="subject" value="<?php echo htmlspecialchars($subject ?? ''); ?>">
                                    </div>
                                    <div class="col-12">
                                        <label for="message" class="form-label">Mensagem *</label>
                                        <textarea class="form-control" id="message" name="message" rows="6" required><?php echo htmlspecialchars($message ?? ''); ?></textarea>
                                    </div>
                                    <div class="col-12 form-check my-2">
                                        <input class="form-check-input" type="checkbox" id="consent" name="consent">
                                        <label class="form-check-label" for="consent">Aceito receber contato da STech Engenharia SU Lda e concordo com os <a href="termos.php" class="text-danger text-decoration-none">Termos de Uso</a></label>
                                    </div>
                                    <div class="col-12 d-flex gap-2 flex-wrap mt-2">
                                        <button type="submit" class="btn btn-danger-brand flex-grow-1"><i class="fa-solid fa-paper-plane me-2"></i>Enviar Solicitação</button>
                                        <a href="https://wa.me/258879390756?text=Ol%C3%A1%20STech%20Engenharia%20SU%20Lda%2C%20gostaria%20de%20um%20or%C3%A7amento." target="_blank" class="btn btn-outline-success"><i class="fab fa-whatsapp me-1"></i> WhatsApp</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Map Section -->
        <section class="map-section" id="mapa">
            <div class="ratio ratio-21x9">
            <iframe src="https://www.google.com/maps/embed?pb=!1m21!1m12!1m3!1d180.5862448311117!2d33.62455607510125!3d-16.14080157774851!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m6!3e0!4m0!4m3!3m2!1d-16.1406721!2d33.624608699999996!5e1!3m2!1spt-PT!2smz!4v1755679065464!5m2!1spt-PT!2smz" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vanilla-masker@1.1.1/build/vanilla-masker.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        // Phone mask
        document.addEventListener('DOMContentLoaded', function() {
            VMasker(document.getElementById('phone')).maskPattern('99 999 9999');
            
            // Form validation (let the form submit normally if valid)
            const form = document.getElementById('contactForm');
            if (form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                });
            }

            // If accessed via #orcamento, prefill subject and focus form
            if (location.hash === '#orcamento') {
                const subject = document.getElementById('subject');
                if (subject && !subject.value) {
                    subject.value = 'Solicitação de Orçamento';
                }
                const nameInput = document.getElementById('name');
                if (nameInput) nameInput.focus();
            }
        });
    </script>
</body>
</html>
