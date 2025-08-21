<?php
// Preencha com suas credenciais SMTP reais e NÃO versione este arquivo com senhas.
// Exemplo para porta 587 (TLS) ou 465 (SSL)
return [
    'host' => 'smtp.seudominio.com',
    'port' => 587,             // 587 (TLS) ou 465 (SSL)
    'encryption' => 'tls',     // 'tls' ou 'ssl'
    'username' => 'usuario@seudominio.com',
    'password' => 'SUA_SENHA_AQUI',
    'from_email' => 'no-reply@stecheng.co.mz',
    'from_name' => 'STech Engenharia',
    'to_email' => 'info@stecheng.co.mz' // altere se necessário
];
