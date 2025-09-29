<?php
require 'conexao.php';


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matricula = $_POST['matriculaAluno'];
    $nome = $_POST['nomeAluno'];
    $turma = $_POST['turmaAluno'];

    $sql = "INSERT INTO alunos (matricula, nome, turma) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $matricula, $nome, $turma);

    if ($stmt->execute()) {
        echo "Aluno cadastrado com sucesso!";
    } else {
        echo "Erro: " . $stmt->error;
    }
}
?>

<form action="" method="post" id="formCad">

</form>

<script src="./assets/js/components.js"></script>
<script src="./assets/js/scripts.js"></script>