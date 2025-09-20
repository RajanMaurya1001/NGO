<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    include '../config.php';
    $sql = " delete from user_reg where id = $id";
    if (mysqli_query($conn, $sql)) {
        echo "<script>
        alert('Data Deleted Succesfully');
        window.location.href='registrationTable.php';
        </script>";
    } else {
        header('Location:registrationTable.php');
    }
}
