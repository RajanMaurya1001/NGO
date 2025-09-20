<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    include '../config.php';
    $sql = "Delete from donate_data where id = $id";
    if (mysqli_query($conn, $sql)) {
        echo "<script>
        alert('Data Delete Succesfully');
        window.location.href= 'donateTable.php';
        </script>";
    } else {
        header('Location:donateTable.php');
    }
}
