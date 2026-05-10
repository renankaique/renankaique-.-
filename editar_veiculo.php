<?php
include 'auth.php';
include 'db_conecta.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $km_litro = (float) $_POST['km_litro'];
    $motorista = $_POST['motorista'];

    $stmt = $conn->prepare("UPDATE veiculos SET marca = ?, modelo = ?, km_litro = ?, motorista = ? WHERE id = ?");
    $stmt->bind_param("ssdsi", $marca, $modelo, $km_litro, $motorista, $id);
    
    if ($stmt->execute()) {
        $msg = urlencode("Veículo atualizado com sucesso!");
        header("Location: cadastro_veiculo.php?msg=" . $msg);
    } else {
        echo "Erro ao atualizar veículo: " . $conn->error;
    }
    
    $stmt->close();
    $conn->close();
}
