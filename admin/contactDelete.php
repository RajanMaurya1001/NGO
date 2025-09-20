<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    include '../config.php';
    $sql = "Delete from contact_data where id = $id";
    if (mysqli_query($conn, $sql)) {
        echo "<script>
        alert('Data Delete Succesfully');
        window.location.href= 'contactTable.php';
        </script>";
    } else {
        header('Location:contactTable.php');
    }
}
