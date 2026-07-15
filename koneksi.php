<?php
$conn = new mysqli("localhost", "root", "", "data_master");
$base_url = "/TP 8 PAW/";

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>