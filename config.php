<?php
// ---- App Config ----
session_start();

// Read DB creds from env (recommended for AWS). Fallbacks for local dev.
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('DB_NAME') ?: 'student_db');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');

// For URL building (adjust if needed)
define('BASE_URL', rtrim((isset($_SERVER['HTTPS'])?'https':'http').'://'.$_SERVER['HTTP_HOST'].dirname($_SERVER['SCRIPT_NAME']), '/'));

// CSRF helper (simple token)
if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }
function csrf_field() { echo '<input type="hidden" name="_csrf" value="'.htmlspecialchars($_SESSION['csrf']).'">'; }
function check_csrf() { if (!isset($_POST['_csrf']) || $_POST['_csrf'] !== $_SESSION['csrf']) { http_response_code(400); die('Bad CSRF token'); } }
?>