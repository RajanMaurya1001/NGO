<?php
include 'config.php';
$sql = "Select * from slider_table";

$result = mysqli_query($conn, $sql);
if ($row = mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_assoc($result);
}

?>

<hero>
    <div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active" data-bs-interval="1000">
                <img src="admin/slider_images/<?= $data['Img_Third'] ?>" class="d-block w-100" alt="..." style="height: 450px;">
            </div>
            <div class="carousel-item" data-bs-interval="1000">
                <img src="admin/slider_images/<?= $data['Img_Second'] ?>" class="d-block w-100" alt="..." style="height: 450px;">
            </div>
            <div class=" carousel-item">
                <img src="admin/slider_images/<?= $data['Img_First'] ?>" class="d-block w-100" alt="..." style="height: 450px;">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval"
            data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</hero>