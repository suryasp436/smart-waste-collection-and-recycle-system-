<?php
header("Content-Type: application/json");
include "db.php";

$sensors = [
    ["id" => 1, "location" => "Sector 21", "level" => 65, "temperature" => 31, "gas" => 12],
    ["id" => 2, "location" => "Green Park", "level" => 48, "temperature" => 29, "gas" => 9],
    ["id" => 3, "location" => "IT Hub", "level" => 92, "temperature" => 34, "gas" => 15],
    ["id" => 4, "location" => "Market Road", "level" => 30, "temperature" => 28, "gas" => 7]
];

echo json_encode($sensors);
?>
