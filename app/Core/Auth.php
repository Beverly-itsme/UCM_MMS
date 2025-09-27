<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function is_logged_in(): bool {
    return isset($_SESSION['user_id']); // ✅ usar 'user_id'
}

function require_login(): void {
    if (!is_logged_in()) {
        header("Location: /ucm_mms/public/login.php?err=Utilizador+nao+autenticado");
        exit;
    }
}

function logout(): void {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

function require_role(string $role): void {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== $role) {
        http_response_code(403);
        exit("❌ Acesso negado. Apenas utilizadores com perfil '$role' podem aceder.");
    }
}

