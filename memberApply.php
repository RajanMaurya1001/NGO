<?php
include 'layout/header.php';
include 'config.php';
?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (empty($_POST['name'])) {
        echo "<script>
        alert('name filed is requred');
        </script>";
    } elseif (empty($_POST['gender'])) {
        echo "<script>
        alert('gender filed is requred');
        </script>";
    } elseif (empty($_POST['dob'])) {
        echo "<script>
        alert('dob filed is requred');
        </script>";
    } elseif (empty($_POST['number'])) {
        echo "<script>
        alert('number filed is requred');
        </script>";
    } elseif (empty($_POST['email'])) {
        echo "<script>
        alert('email filed is requred');
        </script>";
    } elseif (empty($_POST['aadhar_number'])) {
        echo "<script>
        alert('aadhar_number filed is requred');
        </script>";
    } elseif (empty($_POST['profession'])) {
        echo "<script>
        alert('profession filed is requred');
        </script>";
    } elseif (empty($_POST['blood_group'])) {
        echo "<script>
        alert('blood_group filed is requred');
        </script>";
    } elseif (empty($_POST['document'])) {
        echo "<script>
        alert('document filed is requred');
        </script>";
    } elseif (empty($_POST['state'])) {
        echo "<script>
        alert('state filed is requred');
        </script>";
    } elseif (empty($_POST['district'])) {
        echo "<script>
        alert('district filed is requred');
        </script>";
    } elseif (empty($_POST['pin_code'])) {
        echo "<script>
        alert('Pin code filed is requred');
        </script>";
    } elseif (empty($_POST['address'])) {
        echo "<script>
        alert('Address filed is requred');
        </script>";
    } elseif (empty($_FILES['image']['name'])) {
        echo "<script>
        alert('Photo filed is requred');
        </script>";
    } elseif (empty($_FILES['document_image']['name'])) {
        echo "<script>
        alert('Document filed is requred');
        </script>";
    } else {
        $name = $_POST['name'];
        $gender = $_POST['gender'];
        $dob = $_POST['dob'];
        $number = $_POST['number'];
        $email = $_POST['email'];
        $aadhar_number = $_POST['aadhar_number'];
        $profession = $_POST['profession'];
        $blood_group = $_POST['blood_group'];
        $document = $_POST['document'];
        $state = $_POST['state'];
        $district = $_POST['district'];
        $pin_code = $_POST['pin_code'];
        $address = $_POST['address'];


        $filename = time() . $_FILES['image']['name'];
        $tempname = $_FILES['image']['tmp_name'];
        move_uploaded_file($tempname, "admin/memberProfile_images/$filename");

        $document_filename = time() . $_FILES['document_image']['name'];
        $document_tempname = $_FILES['document_image']['tmp_name'];
        move_uploaded_file($document_tempname, "admin/memberDoc_images/$document_filename");

        $otherDoc_filename = time() . $_FILES['otherDoc_image']['name'];
        $otherDoc_tempname = $_FILES['otherDoc_image']['tmp_name'];
        move_uploaded_file($otherDoc_tempname, "admin/memberOtherDoc_images/$otherDoc_filename");

        $sql = "Insert into  memberapply_data(`name`,`gender`,`dob`,`number`,`email`,`aadhar_number`,`profession`,`blood_group`,`document`,`state`,`district`, `pin_code`, `address`, `image`,`document_image`, `otherDoc_image`) values('$name','$gender','$dob','$number', '$email', '$aadhar_number','$profession', '$blood_group', '$document','$state','$district','$pin_code','$address','$filename', '$document_filename','$otherDoc_filename')";


        if (mysqli_query($conn, $sql)) {
            echo "<script>
            alert('Data Inserted Succesfully');
            </script>";
        }
    }
}

?>

<main>
    <!-- For Vollenteer Form start -->
    <section>
        <div class="container text-center mt-5 d-flex justify-content-center">
            <h1 class="header-heading" style="width: 20%;">MEMBERS APPLY FORM</h1>
        </div>
        <div class="container my-5">

            <form action="" class="form-outer" method="post" enctype="multipart/form-data">
                <div class="row ">
                    <div class="col-lg-4 py-3">
                        <label for="" class="donate-label fw-semibold">Full Name:</label>
                        <input type="text" name="name" class="donate-inp">
                    </div>
                    <div class="col-lg-4 py-3">
                        <label for="" class="donate-label fw-semibold">Gender:</label>
                        <select name="gender" id="" class="donate-inp">
                            <option value="" name="gender">--select--</option>
                            <option value="Male" name="gender">Male</option>
                            <option value="Female" name="gender">Female</option>
                        </select>
                    </div>
                    <div class="col-lg-4 py-3">
                        <label for="" class="donate-label fw-semibold">Date Of Birth:</label>
                        <input type="date" name="dob" class="donate-inp">
                    </div>
                    <div class="col-lg-4 py-3">
                        <label for="" class="donate-label fw-semibold">Mobile Number:</label>
                        <input type="text " name="number" class="donate-inp">
                    </div>
                    <div class="col-lg-4 py-3">
                        <label for="" class="donate-label fw-semibold">Email:</label>
                        <input type="text " name="email" class="donate-inp">
                    </div>
                    <div class="col-lg-4 py-3">
                        <label for="" class="donate-label fw-semibold">Aadhar Number:</label>
                        <input type="text " name="aadhar_number" class="donate-inp">
                    </div>

                    <div class="col-lg-4 py-3">
                        <label class="donate-label fw-semibold">Profession:</label>
                        <select name="profession" id="" class="donate-inp">
                            <option value="" name="profession">--select--</option>
                            <option value="Goverment Job" name="profession">Goverment Job</option>
                            <option value="Private Job" name="profession">Private Job</option>
                            <option value="Student" name="profession">Student</option>
                            <option value="Software Engineer" name="profession">Software Engineer</option>
                        </select>
                    </div>
                    <div class="col-lg-4 py-3">
                        <label class="donate-label fw-semibold">Blood Group:</label>
                        <select name="blood_group" id="" class="donate-inp">
                            <option value="">--select--</option>
                            <option value="A+" name="blood_group">A+</option>
                            <option value="AB" name="blood_group">AB</option>
                            <option value="O" name="blood_group">O</option>
                            <option value="B" name="blood_group">B</option>
                        </select>
                    </div>
                    <div class="col-lg-4 py-3">
                        <label for="" class="donate-label fw-semibold">Document Id:</label>
                        <select name="document" id="" class="donate-inp">
                            <option value="" name="document">--select--</option>
                            <option value="Pan Card" name="document">Pan Card</option>
                            <option value="Aadhar Card" name="document">Aadhar Card</option>
                            <option value="Driving Licence" name="document">Driving Licence</option>
                            <option value="Voter Id" name="document">Voter Id</option>
                        </select>
                    </div>
                    <div class="col-lg-4 py-3">
                        <label for="" class="donate-label fw-semibold">State:</label>
                        <select name="state" id="" class="donate-inp">
                            <option value="" name="state">--select--</option>
                            <option value="Uttar Pradesh" name="state">Uttar Pradesh</option>
                            <option value="Delhi" name="state">Delhi</option>
                            <option value="Bihaar" name="state">Bihaar</option>
                            <option value="Kolkataa" name="state">Kolkataa</option>
                        </select>
                    </div>
                    <div class="col-lg-4 py-3">
                        <label for="" class="donate-label fw-semibold">District:</label>
                        <select name="district" id="" class="donate-inp">
                            <option value="">--select--</option>
                            <option value="Deoria" name="district">Deoria</option>
                            <option value="Ayodhya" name="district">Ayodhya</option>
                            <option value="Lucknow" name="district">Lucknow</option>
                            <option value="Noaida" name="district">Noaida</option>
                        </select>
                    </div>
                    <div class="col-lg-4 py-3">
                        <label for="" class="donate-label fw-semibold">Pin Code:</label>
                        <input type="text" name="pin_code" class="donate-inp">
                    </div>
                    <div class="col-lg-12 py-3">
                        <label for="" class="donate-label fw-semibold">Address:</label>
                        <textarea name="address" id="" class="donate-inp"></textarea>
                    </div>
                    <div class="col-lg-4 py-3">
                        <label for="" class="donate-label fw-semibold">Photo:</label>
                        <input type="file" name="image" class="form-control">

                    </div>
                    <div class="col-lg-4 py-3">
                        <label for="" class="donate-label fw-semibold">Document Id :</label>
                        <input type="file" name="document_image" class="form-control">

                    </div>
                    <div class="col-lg-4 py-3">
                        <label class="donate-label fw-semibold">Other Document:</label>
                        <input type="file" name="otherDoc_image" class="form-control">

                    </div>

                </div>
                <div class="col-lg-12 d-flex justify-content-center p-5">
                    <button type="submit" class="donate-btn">Submit</button>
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