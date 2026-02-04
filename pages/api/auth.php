<?php
// api/auth.php
// Recibe username + password, descarga snapshot JSON de peer y valida

require_once __DIR__ . '/../../config.php';

// === FUNCIONES ===

function get_snapshot_from_peer() {
    $json = @file_get_contents(PEER_SNAPSHOT_URL);
    if ($json === false) return null;
    $data = json_decode($json, true);
    return $data ?: null;
}

function verify_signature($payload_array, $signature_base64, $public_key_pem) {
    $payload_json = json_encode($payload_array, JSON_UNESCAPED_SLASHES);
    $signature = base64_decode($signature_base64);
    return openssl_verify($payload_json, $signature, $public_key_pem, OPENSSL_ALGO_SHA256) === 1;
}

function check_password($input_password, $stored_hash) {
    // SECURITY WARNING: Storing passwords using a single round of SHA256 is highly insecure
    // and vulnerable to brute-force and rainbow table attacks.
    // This implementation is constrained by the hash format provided by the external peer snapshot.
    //
    // TODO: Migrate to a secure password hashing scheme as soon as possible.
    // For any new password management system under this application's control,
    // ALWAYS use password_hash() to create hashes and password_verify() to check them.
    //
    // Example of secure usage:
    // $hash_to_store = password_hash($user_password, PASSWORD_ARGON2ID);
    // if (password_verify($submitted_password, $hash_to_store)) { ... }

    // hash del snapshot: sha256 simple
    return hash('sha256', $input_password) === $stored_hash;
}

// === MAIN LOGIC ===

// Silenciar errores para no interferir con la respuesta JSON
error_reporting(0);
header('Content-Type: application/json');

session_start();

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if (!$username || !$password) {
    echo json_encode(['success' => false, 'error' => 'Usuario y contraseña requeridos']);
    exit;
}

$snapshot = get_snapshot_from_peer();
if (!$snapshot) {
    echo json_encode(['success' => false, 'error' => 'No se pudo obtener snapshot del peer']);
    exit;
}

$signature = isset($snapshot['signature']) ? $snapshot['signature'] : '';
$payload = array(
    'profiles' => $snapshot['profiles'],
    'signPublicKey' => $snapshot['signPublicKey'],
    'timestamp' => $snapshot['timestamp']
);

if (!verify_signature($payload, $signature, PEER_PUBLIC_KEY)) {
    echo json_encode(['success' => false, 'error' => 'Firma del snapshot inválida']);
    exit;
}

if (!isset($snapshot['profiles'][$username])) {
    echo json_encode(['success' => false, 'error' => 'Usuario no encontrado']);
    exit;
}

$user_profile = $snapshot['profiles'][$username];

if (!check_password($password, $user_profile['passwordHash'])) {
    echo json_encode(['success' => false, 'error' => 'Contraseña incorrecta']);
    exit;
}

$_SESSION['user'] = array(
    'username' => $username,
    'fullName' => $user_profile['fullName'],
    'email' => isset($user_profile['email']) ? $user_profile['email'] : ''
);

echo json_encode(array(
    'success' => true,
    'profile' => $_SESSION['user']
));
