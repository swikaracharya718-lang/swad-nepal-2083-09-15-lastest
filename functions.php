<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
$applicationRoot = realpath(dirname(__DIR__));
$applicationBasePath = '';
if ($documentRoot !== false && $applicationRoot !== false
    && strncasecmp($applicationRoot, $documentRoot, strlen($documentRoot)) === 0) {
    $applicationBasePath = trim(substr($applicationRoot, strlen($documentRoot)), '\\/');
}
define('APP_BASE_PATH', $applicationBasePath === '' ? '' : '/' . str_replace('\\', '/', $applicationBasePath));

function base_url($path = '')
{
    $path = ltrim((string)$path, '/');

    return APP_BASE_PATH . ($path !== '' ? '/' . $path : '/');
}

function clean($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect($path)
{
    header('Location: ' . (preg_match('~^https?://~i', $path) ? $path : base_url($path)));
    exit;
}

function flash_set($message, $type = 'success')
{
    $_SESSION['flash'] = ['message' => (string)$message, 'type' => (string)$type];
}

function flash_get()
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $flash;
}

function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

function current_user_id()
{
    return $_SESSION['user_id'] ?? null;
}

function require_login()
{
    if (!is_logged_in()) {
        flash_set('Please log in to continue.', 'error');
        redirect('login.php');
    }
}

function star_rating_html($rating)
{
    $rating = max(0, min(5, (int)round((float)$rating)));
    return str_repeat('&#9733;', $rating) . str_repeat('&#9734;', 5 - $rating);
}

function restaurant_fallback_image($category = '')
{
    $category = strtolower((string)$category);
    if (strpos($category, 'momo') !== false) {
        $photo = 'photo-1655648316042-1a863d182d29';
    } elseif (strpos($category, 'street') !== false) {
        $photo = 'photo-1595917248955-a96ace4780b6';
    } elseif (strpos($category, 'thakali') !== false || strpos($category, 'newari') !== false || strpos($category, 'nepali') !== false || strpos($category, 'thali') !== false) {
        $photo = 'photo-1668337624325-e49fd5bf1446';
    } elseif (strpos($category, 'dessert') !== false) {
        $photo = 'photo-1728034262181-48eb56d61bb7';
    } else {
        $photo = 'photo-1595917248955-a96ace4780b6';
    }

    return 'https://images.unsplash.com/' . $photo . '?auto=format&fit=crop&w=900&q=80';
}

function google_client_id()
{
    return getenv('GOOGLE_CLIENT_ID') ?: '';
}

function google_enabled()
{
    return google_client_id() !== '';
}
