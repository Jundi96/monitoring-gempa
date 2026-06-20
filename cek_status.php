<?php
$conn = mysqli_connect("localhost", "root", "", "db_gempa");

$query = mysqli_query($conn, "SELECT id FROM data_gempa ORDER BY id DESC LIMIT 1");
$row = mysqli_fetch_assoc($query);

if(!$row){
    echo json_encode(["id" => 0]);
} else {
    echo json_encode($row);
}
