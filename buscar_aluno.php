<?php
require 'conexao.php';

header('Content-Type: application/json');

if (isset($_GET['matricula'])) {
    $matricula = $_GET['matricula'];

    $sql = "SELECT * FROM alunos WHERE matricula = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $matricula);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        echo json_encode($row);
    } else {
        echo json_encode(["erro" => "Aluno não encontrado"]);
    }
}
?>
