<?php
require 'db.php';

$query = "SELECT * FROM Thuoc";
$result = $conn->query($query);

$thuoc = [];
while ($row = $result->fetch_assoc()) {
    $thuoc[] = $row;
}
echo json_encode($thuoc);
?>
