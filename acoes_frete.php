<?php
include 'auth.php';
include 'db_conecta.php';

// Mudar status
if (isset($_GET['id']) && isset($_GET['status'])) {
    $id     = (int) $_GET['id'];
    $status = $_GET['status'] === 'Entregue' ? 'Entregue' : 'Pendente';

    $stmt = $conn->prepare("UPDATE fretes SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    $stmt->close();

    $msg = urlencode("Status atualizado para {$status}!");
    header("Location: listar.php?msg=" . $msg);
    exit;
}

// Excluir
if (isset($_GET['excluir'])) {
    $id = (int) $_GET['excluir'];

    $stmt = $conn->prepare("DELETE FROM fretes WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    $msg = urlencode("Frete excluído com sucesso.");
    header("Location: listar.php?msg=" . $msg);
    exit;
}

header("Location: listar.php");
exit;
?>
