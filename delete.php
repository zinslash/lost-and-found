<?php
session_start();
include 'config.php';
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    mysqli_query($conn, "DELETE FROM items WHERE item_id='$id'");
    header("Location: list.php?deleted=1");
}
exit();
?>