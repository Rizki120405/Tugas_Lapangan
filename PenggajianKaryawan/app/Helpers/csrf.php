<?php

function generate_csrf_token()
{
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    
    return $_SESSION['csrf_token'];
}

function validate_csrf_token($token)
{
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function csrf_token()
{
    return generate_csrf_token();
}

function csrf_field()
{
    return '<input type="hidden" name="csrf_token" value="' . generate_csrf_token() . '">';
}

function csrf_verify()
{
    $token = $_POST['csrf_token'] ?? '';
    
    if (!validate_csrf_token($token)) {
        http_response_code(419);
        die('CSRF token mismatch');
    }
}