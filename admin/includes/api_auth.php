<?php
/**
 * JSON auth guard for admin API endpoints (Phase 0 / P0 fix).
 *
 * Unlike admin/includes/auth.php, which redirects to the login page,
 * this returns 401 JSON so fetch()/AJAX callers get a clear error.
 * Usage (first line after <?php):
 *   require_once __DIR__ . '/../includes/api_auth.php';
 */
if (defined('ADMIN_API_AUTH_LOADED')) return;
define('ADMIN_API_AUTH_LOADED', true);

require_once __DIR__ . '/../../includes/session_init.php';
spx_session_start();
require_once __DIR__ . '/../../includes/logger.php';

if (!isset($_SESSION['admin'])) {
    spx_log('admin_api_auth_failed', [
        'path' => $_SERVER['REQUEST_URI'] ?? null,
    ]);
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => ['code' => 'unauthenticated', 'message' => 'Admin login required']]);
    exit;
}
