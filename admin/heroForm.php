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
$conn = mysqli_connect('localhost', 'root', '', 'ngo');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $filename = time() . $_FILES['Img_First']['name'];
    $tempname = $_FILES['Img_First']['tmp_name'];
    move_uploaded_file($tempname, "slider_images/$filename");

    $second_filename = time() . $_FILES['Img_Second']['name'];
    $second_tempname = $_FILES['Img_Second']['tmp_name'];
    move_uploaded_file($second_tempname, "slider_images/$second_filename");

    $third_filename = time() . $_FILES['Img_Third']['name'];
    $third_tempname = $_FILES['Img_Third']['tmp_name'];
    move_uploaded_file($third_tempname, "slider_images/$third_filename");

    $sql = "Insert into slider_table(`Img_First`,`Img_Second`,`Img_Third`) values('$filename','$second_filename','$third_filename')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
        alert ('Data Inserted Succesfully');   
        window.location.href = 'heroTable.php';
        </script> ";
    } else {
        header('Locaton:heroTable.php');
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
                            <label for="" class="w-100  mt-3  input-con text-dark">Img-First</label>
                            <input type="file" name="Img_First" class="form-control">
                            <label for="" class="w-100 mt-3  input-con text-dark">Img-Second</label>
                            <input type="file" name="Img_Second" class="form-control">
                            <label for="" class="w-100 mt-3  input-con text-dark">Img-Third</label>
                            <input type="file" name="Img_Third" class="form-control mb-5">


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