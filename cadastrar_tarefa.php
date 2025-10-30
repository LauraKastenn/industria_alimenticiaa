<?php
include('db.php');


$descricao = $_POST['descricao'];
$setor = $_POST['setor'];
$usuario_id = $_POST['usuario_id'];
$prioridade = $_POST['prioridade'];


$sql = "INSERT INTO tarefas (descricao, setor, usuario_id, prioridade)
        VALUES ('$descricao', '$setor', '$usuario_id', '$prioridade')";


if ($conn->query($sql) === TRUE) {
    echo "<script>alert ('Tarefa cadastrada com sucesso!'); window.location='index.php';</script>";
} else {
    echo "Erro: " . $conn->error;
}
$conn->close();
?>



