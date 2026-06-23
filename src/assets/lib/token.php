<?php
session_start();

$TOKEN_LENGTH = 16;//16*2=32バイト
$bytes = openssl_random_pseudo_bytes($TOKEN_LENGTH);
$token = bin2hex($bytes);
$_SESSION['token'] = $token;

header("Content-Type: application/json; charset=utf-8");
echo json_encode( $token );
