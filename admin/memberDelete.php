<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    include '../config.php';
    $sql = " delete from memberapply_data where id = $id";
    if (mysqli_query($conn, $sql)) {
        echo "<script>
        alert('Data Deleted Succesfully');
        window.location.href='memberTable.php';
        </script>";
    } else {
        header('Location:memberTable.php');
    }
}
