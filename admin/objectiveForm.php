<?php
include 'layout/header.php';
include '../config.php';
?>

<?php
include 'layout/sidebar.php';
?>

<?php
include('layout/second-header.php');
?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $heading = $_POST['heading'];
    $description = $_POST['description'];

    $filename = time() . $_FILES['image']['name'];
    $tempname = $_FILES['image']['tmp_name'];
    move_uploaded_file($tempname, "objective_images/$filename");

    $sql = "Insert into objective_table(`heading`,`description`,`image`) values('$heading','$description','$filename')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
        alert ('Data Inserted Succesfully');   
        window.location.href = 'objectiveTable.php';
        </script> ";
    } else {
        header('Locaton:objectiveTable.php');
    }
}

?>



<!-- MAIN CONTENT-->
<div class="main-content">
    <div class="section__content section__content--p30">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6">
                </div>
            </div>
            <div class="row m-t-30">
                <div class="col-md-12 ">
                    <!-- DATA TABLE-->
                    <div class="p-3">
                        <h3 class="w-100 p-2 mb-3 bg-success text-center" style="font-weight: 600;">SLIDER DATA</h3>
                        <form action="" class="bg-success-subtle" method="POST" enctype="multipart/form-data">
                            <input type="text" name="heading" placeholder="Enter Heading" class="w-100 p-2 mb-3 input-con">
                            <input type="text" name="description" placeholder="Enter Description" class="w-100 p-2 mb-3 input-con">
                            <label for="" class="w-100  mt-1   input-con text-dark">IMAGE</label>
                            <input type="file" name="image" class="form-control mb-3">

                            <button type="submit" class="w-100 p-2  bg-success">SUBMIT</button>
                        </form>
                    </div>




                </div>
                <!-- END DATA TABLE-->
            </div>
        </div>
    </div>
</div>
</div>
</div>

</div>

<?php
include 'layout/footer.php';
?>