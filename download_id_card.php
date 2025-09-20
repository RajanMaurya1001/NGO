<?php
// session_start();
include 'layout/header.php';
include 'config.php';
// require('fpdf.php');

if (!isset($_SESSION['id_card'])) {
    header("location:idCard.php");
}
?>
<?php

$aadhar_number = $_SESSION['id_card'];

$sql = "Select * from memberapply_data where aadhar_number = '$aadhar_number'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    $record = mysqli_fetch_assoc($result);
}



?>

<main>
    <section>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 id_outer">
                    <div class="card my-5 id_inner">
                        <div class="card-body">
                            <h5 class="card-title id_heading">NGO</h5>

                            <div class="id_img">
                                <img src="admin/memberProfile_images/<?= $record['image'] ?>" alt="Image" width="100px" height="100px" id="idImage"><br><br>
                            </div>
                            <p class="card-text id_data">
                            <h6 class="id_text">Name: <span> <?= $record['name'] ?></span></h6><br>
                            <h6 class="id_text">Profession: <span> <?= $record['profession'] ?></span></h6>
                            <br>
                            <h6 class="id_txt"> Phone No: <span class="text-id"> <?= $record['number'] ?></span></h6><br>
                            <h6 class="id_txt">Email: <span class="text-id"> <?= $record['email'] ?></span></h6><br>
                            <h6 class="id_txt">Address: <span class="text-id"> <?= $record['address'] ?></span></h6>
                            </p>
                        </div>
                    </div>

                </div>
                <div class="id_down_button">
                    <!-- <a href="#" class="btn btn-primary" onclick="downloadPDF()>Download ID Card</a> -->
                    <button onclick=" downloadPDF()" class="btn btn-primary">Download ID Card</button>
                </div>

            </div>
        </div>
    </section>
</main>

<script>
    function downloadPDF() {
        var {
            jsPDF
        } = window.jspdf;
        var doc = new jsPDF();

        var img = document.getElementById('idImage');
        var canvas = document.createElement("canvas");
        var ctx = canvas.getContext("2d");

        canvas.width = img.width;
        canvas.height = img.height;
        ctx.drawImage(img, 0, 0, img.width, img.height);

        var imgData = canvas.toDataURL("/admin/memberProfile_images");
        doc.addImage(imgData, 'PNG', 80, 80, 50, 50);

        doc.text("ID Card", 50, 0);
        doc.text("Name: <?php echo $record['name']; ?>", 10, 30);
        doc.text("Profession: <?php echo $record['profession']; ?>", 10, 40);
        doc.text("Phone: <?php echo $record['number']; ?>", 10, 50);
        doc.text("Email: <?php echo $record['email']; ?>", 10, 60);
        doc.text("Address: <?php echo $record['address']; ?>", 10, 70);


        doc.save("ID_Card.pdf");
    }
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>




<?php
include 'layout/footer.php';
?>