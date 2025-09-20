<?php
session_start();
include 'layout/header.php';
include 'config.php';
if (isset($_SESSION['id_card'])) {
    header('Location:download_id_card.php');
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $aadhar_number = $_POST['aadhar_number'];
    // $dob = $_POST['dob'];

    $sql = "Select * from memberapply_data where aadhar_number = '$aadhar_number'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        // $row = mysqli_fetch_assoc($result);
        $_SESSION['id_card'] = $aadhar_number;
        echo "<script>
            alert('Correct');
            window.location.href= 'download_id_card.php';
            </script>";
    } else {
        echo "<script>
            alert('Aadhar Is Incorrect');
            window.location.href='idCard.php'
            </script>";
    }
}
?>

<main>
    <!-- For Vollenteer Form start -->
    <section>
        <div class="container text-center mt-5 d-flex justify-content-center">
            <h1 class="header-heading" style="width: 20%;">DOWNLOAD ID CARD</h1>
        </div>
        <div class="container my-5">

            <form action="" class="form-outer" method="POST">
                <div class="row d-flex justify-content-center">
                    <div class="col-lg-8 py-3">
                        <label for="" class="donate-label fw-semibold">Aadhar:</label>
                        <input type="text" name="aadhar_number" class="donate-inp" placeholder="Aadhar">
                    </div>
                    <!-- <div class="col-lg-8 py-3">
                        <label for="" class="donate-label fw-semibold">Date Of Birth:</label>
                        <input type="text" name="dob" class="donate-inp" placeholder="Date Of BIrth">
                    </div> -->


                </div>
                <div class="col-lg-12 d-flex justify-content-center p-5">
                    <button type="submit" class="donate-btn" style="width: 15%;">DOWNLOAD</button>
                </div>
            </form>

        </div>

        </div>
    </section>
    <!-- Vollenteer form end -->

</main>
<?php
include 'layout/footer.php';
?>