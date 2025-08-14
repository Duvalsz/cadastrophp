<?php
// Conexão com o banco de dados (ajuste os valores conforme seu ambiente)
$host = 'localhost';
$db = 'clientes';
$user = 'root';
$pass = 'aluno';

$conn = new mysqli($host, $user, $pass, $db);

// Verifica a conexão
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

// Consulta SQL para obter os dados
$sql = "SELECT id, login, senha FROM usuarios";
$result = $conn->query($sql);

// Verifica se há resultados
if ($result->num_rows > 0) {
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Email (login)</th><th>Senha (hash)</th></tr>";

    // Saída dos dados de cada linha
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["login"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["senha"]) . "</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "Nenhum usuário encontrado.";
}

// Fecha a conexão
$conn->close();
?>
