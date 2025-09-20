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
    } elseif (empty($_POST['number'])) {
        echo "<script>
        alert('number filed is requred');
        </script>";
    } elseif (empty($_POST['email'])) {
        echo "<script>
        alert('email filed is requred');
        </script>";
    } elseif (empty($_POST['pancard'])) {
        echo "<script>
        alert('pancard filed is requred');
        </script>";
    } elseif (empty($_POST['amount'])) {
        echo "<script>
        alert('amount filed is requred');
        </script>";
    } elseif (empty($_POST['document'])) {
        echo "<script>
        alert('document filed is requred');
        </script>";
    } elseif (empty($_POST['d_number'])) {
        echo "<script>
        alert('d_number filed is requred');
        </script>";
    } elseif (empty($_POST['address'])) {
        echo "<script>
        alert('address filed is requred');
        </script>";
    } elseif (empty($_FILES['image']['name'])) {
        echo "<script>
        alert('image filed is requred');
        </script>";
    } elseif (empty($_FILES['docFront_image']['name'])) {
        echo "<script>
        alert('docFront_image filed is requred');
        </script>";
    } elseif (empty($_FILES['docBack_image']['name'])) {
        echo "<script>
        alert('docBack_image filed is requred');
        </script>";
    } else {
        $name = $_POST['name'];
        $number = $_POST['number'];
        $email = $_POST['email'];
        $pancard = $_POST['pancard'];
        $amount = $_POST['amount'];
        $document = $_POST['document'];
        $d_number = $_POST['d_number'];
        $address = $_POST['address'];

        $filename = time() . $_FILES['image']['name'];
        $tempname = $_FILES['image']['tmp_name'];
        move_uploaded_file($tempname, "admin/donar_image/$filename");

        $docFront_filename = time() . $_FILES['docFront_image']['name'];
        $docFront_tempname = $_FILES['docFront_image']['tmp_name'];
        move_uploaded_file($docFront_tempname, "admin/documentFront_image/$docFront_filename");

        $docBack_filename = time() . $_FILES['docBack_image']['name'];
        $docBack_tempname = $_FILES['docBack_image']['tmp_name'];
        move_uploaded_file($docBack_tempname, "admin/documentBack_image/$docBack_filename");

        $sql = "Insert into  donate_data(`name`,`number`,`email`, `pancard`, `amount`, `document`, `d_number`, `address`, `image`,`docFront_image`, `docBack_image`) values('$name','$number','$email','$pancard', '$amount', '$document','$d_number', '$address', '$filename', '$docFront_filename','$docBack_filename')";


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
            <h1 class="header-heading">Donate From</h1>
        </div>
        <div class="container my-5">

            <form action="" class="form-outer" method="POST" enctype="multipart/form-data">
                <div class="row ">
                    <div class="col-lg-4 py-3">
                        <label for="" class="donate-label">Full Name:</label>
                        <input type="text" name="name" class="donate-inp">
                    </div>
                    <div class="col-lg-4 py-3">
                        <label for="" class="donate-label">Mobile No.</label>
                        <input type="text " name="number" class="donate-inp">
                    </div>
                    <div class="col-lg-4 py-3">
                        <label for="" class="donate-label">Email:</label>
                        <input type="text " name="email" class="donate-inp">
                    </div>
                    <div class="col-lg-4 py-3">
                        <label for="" class="donate-label">Pancard No.:</label>
                        <input type="text " name="pancard" class="donate-inp">
                    </div>

                    <div class="col-lg-4 py-3">
                        <label for="" class="donate-label">Amount:</label>
                        <input type="number" name="amount" class="donate-inp">
                    </div>
                    <div class="col-lg-4 py-3">
                        <label for="" class="donate-label">Document Type:</label>
                        <select name="document" id="" class="donate-inp">
                            <option value="Pan Card" name="document">Pan Card</option>
                            <option value="Adhar Card" name="document">Adhar Card</option>
                            <option value="Driving Licence" name="document">Driving Licence</option>
                            <option value="Voter Id" name="document">Voter Id</option>
                        </select>
                    </div>
                    <div class="col-lg-4 py-3">
                        <label for="" class="donate-label">Document Number:</label>
                        <input type="text" name="d_number" class="donate-inp">
                    </div>
                    <div class="col-lg-8 py-3">
                        <label for="" class="donate-label">Address:</label>
                        <textarea name="address" id="" class="donate-inp"></textarea>
                    </div>
                    <div class="col-lg-4 py-3">
                        <label for="" class="donate-label">Photo:</label>
                        <input type="file" name="image" class="form-control">

                    </div>
                    <div class="col-lg-4 py-3">
                        <label for="" class="donate-label">Document Front :</label>
                        <input type="file" name="docFront_image" class="form-control">

                    </div>
                    <div class="col-lg-4 py-3">
                        <label for="" class="donate-label">Document Back:</label>
                        <input type="file" name="docBack_image" class="form-control">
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