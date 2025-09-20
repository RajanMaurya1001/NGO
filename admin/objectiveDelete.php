<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    include '../config.php';
    $sql = " delete from objective_table where id = $id";
    if (mysqli_query($conn, $sql)) {
        echo "<script>
        alert('Data Deleted Succesfully');
        window.location.href='objectiveTable.php';
        </script>";
    } else {
        header('Location:objectiveTable.php');
    }
}
