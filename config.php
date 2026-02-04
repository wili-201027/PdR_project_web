<?php
// config.php

// URL del nodo puente (gateway) al que PHP hará las peticiones.
// IMPORTANTE: Debe ser una URL segura (HTTPS) en un entorno de producción.
define('GATEWAY_URL', 'http://localhost:8080/validate_credentials');

// Clave pública del nodo puente para verificar la firma de las respuestas.
// En un caso real, esta clave debe ser gestionada de forma segura.
// Esta es una clave de ejemplo generada con OpenSSL (par de claves RSA de 2048 bits).
define('GATEWAY_PUBLIC_KEY', <<<EOD
-----BEGIN PUBLIC KEY-----
MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAy/f/B2/O3VbVd/7aYV5E
yJ4yWJp5e8V/p8a/sJz3j4a3t6C3eS5R0bVc2p5v3g+b8u9n3q8a3w2fV6E/s8z/e
D/a5c4h6w0bT8p9p/x5n3q5f4W6c7s8v/d3a+f6v/a3c6h8w+e5d4s3b2a1c0v9e8
r/h6b7p5o3q9s8c/e2a1b0c9d8e7f6g5h4i3k2j1l0m/n9o8p7q6r5s4t3u2v1w0x
/y9z8a7b6c5d4e3f2g1h0j/k9l8m7n6o5p4q3r2s1t0u/v9w8x7y6z5a4b3c2d1e
/f0g9h8j7k6l5m4n3o2p1q0r/s9t8u6v5w4x3y2z1a/b+c/d0e/f/g==
-----END PUBLIC KEY-----
EOD
);

// === PEER-TO-PEER LOGIN CONFIG ===

// URL del snapshot exportado por el peer
define('PEER_SNAPSHOT_URL', 'https://example.com/snapshot_peer.json');

// Clave pública del peer (base64 / PEM)
define('PEER_PUBLIC_KEY', <<<EOD
-----BEGIN PUBLIC KEY-----
MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAtTn0jTnLziCQxEXAMPLE
...
-----END PUBLIC KEY-----
EOD
);
