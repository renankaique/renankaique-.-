<?php
$host = "localhost";
$user = "root";
$pass = ""; 
$db   = "sistema_frete";

// Criando a conexão de forma simples
$conn = new mysqli($host . ":3307", $user, $pass, $db);

// Verificando se deu erro
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}
?>