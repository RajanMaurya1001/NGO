<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    include '../config.php';
    $sql = " delete from slider_table where id = $id";
    if (mysqli_query($conn, $sql)) {
        echo "<script>
        alert('Data Deleted Succesfully');
        window.location.href='heroTable.php';
        </script>";
    } else {
        header('Location:heroTable.php');
    }
}
