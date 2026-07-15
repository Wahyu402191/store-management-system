<?php
include "../koneksi.php";

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = mysqli_query($conn, "DELETE FROM users WHERE id_user = $id");
    header("location: user.php");
    exit;
}

$conn->close();
?>