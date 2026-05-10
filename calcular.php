<?php
include 'db_conecta.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $material   = $_POST['material'];
    $distancia  = (float) $_POST['distancia'];
    $peso       = isset($_POST['peso']) && $_POST['peso'] !== '' ? (float) $_POST['peso'] : 0;
    $veiculo_id = (int) $_POST['veiculo_id'];
    $urgencia   = isset($_POST['urgencia']) ? $_POST['urgencia'] : 'Normal';

    // Busca dados do veículo
    $sql_v  = "SELECT km_litro FROM veiculos WHERE id = ?";
    $stmt_v = $conn->prepare($sql_v);
    $stmt_v->bind_param("i", $veiculo_id);
    $stmt_v->execute();
    $veiculo  = $stmt_v->get_result()->fetch_assoc();
    $km_litro = $veiculo ? (float)$veiculo['km_litro'] : 4.0;

    // Cálculo
    $preco_diesel      = 6.10;
    $custo_combustivel = ($distancia / $km_litro) * $preco_diesel;
    $taxa_fixa         = 50.00;
    $adicional_peso    = ($peso > 500) ? ($peso - 500) * 0.10 : 0;
    $adicional_urgencia = ($urgencia === 'Alta') ? 30.00 : 0;
    $lucro             = ($custo_combustivel + $taxa_fixa + $adicional_urgencia) * 0.40;
    $valor_total       = $custo_combustivel + $taxa_fixa + $adicional_peso + $adicional_urgencia + $lucro;

    // Salva no banco
    $sql_s  = "INSERT INTO fretes (material, distancia, peso, urgencia, valor_total) VALUES (?, ?, ?, ?, ?)";
    $stmt_s = $conn->prepare($sql_s);
    $stmt_s->bind_param("ssdsd", $material, $distancia, $peso, $urgencia, $valor_total);

    if ($stmt_s->execute()) {
        $valorFormatado = number_format($valor_total, 2, ',', '.');
        $msg = urlencode("Frete calculado! {$material} › R\$ {$valorFormatado}");
        header("Location: listar.php?msg=" . $msg);
        exit;
    } else {
        echo "Erro ao salvar frete: " . $conn->error;
    }

    $stmt_v->close();
    $stmt_s->close();
    $conn->close();
}
?>