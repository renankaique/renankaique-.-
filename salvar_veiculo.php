<?php
include 'auth.php';
include 'db_conecta.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $marca     = $_POST['marca'];
    $modelo    = $_POST['modelo'];
    $km_litro  = (float) $_POST['km_litro'];
    $motorista = $_POST['motorista'];

    $sql  = "INSERT INTO veiculos (marca, modelo, km_litro, motorista) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssds", $marca, $modelo, $km_litro, $motorista);

    if ($stmt->execute()) {
        $msg = urlencode("Veículo {$marca} {$modelo} cadastrado com sucesso!");
        header("Location: cadastro_veiculo.php?msg=" . $msg);
        exit;
    } else {
        echo "Erro ao cadastrar: " . $conn->error;
    }
}
?>