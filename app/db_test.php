<?php

$conn = new mysqli(
    "localhost",
    "cyber_user",
    "Cyber12345!",
    "cyber_monitoring"
);

if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}

$result = $conn->query(
    "SELECT id, full_name, email, role FROM users"
);

echo "<h1>Кибер-Мониторинг</h1>";
echo "<h2>Пользователи системы</h2>";

echo "<table border='1' cellpadding='8'>";
echo "<tr>
<th>ID</th>
<th>Имя</th>
<th>Email</th>
<th>Роль</th>
</tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['full_name'] . "</td>";
    echo "<td>" . $row['email'] . "</td>";
    echo "<td>" . $row['role'] . "</td>";
    echo "</tr>";
}

echo "</table>";

$conn->close();

?>
