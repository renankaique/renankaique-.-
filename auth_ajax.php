<?php
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $senha = $_POST['senha'] ?? '';
    
    // Credenciais padrão para liberar a edição
    if ($usuario === 'admin' && ($senha === '1234' || $senha === 'rezende')) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Usuário ou senha incorretos!']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Método inválido.']);
}
