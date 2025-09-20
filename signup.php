<?php
include 'layout/header.php';
include 'config.php';
?>

<!-- Backend Code Start -->
<?php
if ($_SERVER['REQUEST_METHOD']  == "POST") {
    if (empty($_POST['name'])) {
        echo '<script>
        alert("Name Field Is required");
        </script>';
    } else if (empty($_POST['email'])) {
        echo '<script>
        alert("Email Field Is required");
        </script>';
    } else if (empty($_POST['password'])) {
        echo '<script>
        alert("Password Field Is required");
        </script>';
    } else if (empty($_POST['c_password'])) {
        echo '<script>
        alert("Conform_Password Field Is required");
        </script>';
    } else if (empty($_FILES['image']['name'])) {
        echo '<script>
        alert("Image Field Is required");
        </script>';
    } else {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $c_password = $_POST['c_password'];
        // $image = $_FILES['image']['name'];
        $filename = time() . $_FILES['image']['name'];
        $tempname = $_FILES['image']['tmp_name'];
        move_uploaded_file($tempname, "admin/user_images/$filename");
        $sql = "Insert into user_reg(`name`,`email`,`password`,`c_password`,`image`) values('$name','$email','$password','$c_password','$filename')";
        if (mysqli_query($conn, $sql)) {
            echo '<script>
            alert("Data Inserted Succesfully");
            </script>';
        }
    }
}
?>
<!-- Backend Code End-->
<main>
    <!-- For Vollenteer Form start -->
    <section>
        <div class="container my-5">
            <form action="" class="form-outer" style="width: 60%; margin: auto;" method="post" enctype="multipart/form-data">
                <div class="container text-center mt-2 d-flex justify-content-center">
                    <h1 class="header-heading m-3" style="width: 40%;">USER REGISTRATION</h1>
                </div>

                <div class="row d-flex justify-content-center">
                    <div class="col-lg-12 py-3">
                        <label for="" class="donate-label fw-semibold">Full Name:</label>
                        <input type="text" name="name" class="donate-inp" placeholder="Name">
                    </div>
                    <div class="col-lg-12 py-3">
                        <label for="" class="donate-label fw-semibold">Email:</label>
                        <input type="text" name="email" class="donate-inp" placeholder="Email">
                    </div>
                    <div class="col-lg-12 py-3">
                        <label for="" class="donate-label fw-semibold">Password:</label>
                        <input type="text" name="password" class="donate-inp" placeholder="Password">
                    </div>
                    <div class="col-lg-12 py-3">
                        <label for="" class="donate-label fw-semibold">Conform Password:</label>
                        <input type="text" name="c_password" class="donate-inp" placeholder="Conform Password">
                    </div>
                    <div class="col-lg-12 py-3">
                        <label for="" class="donate-label fw-semibold">Profile Picture:</label>
                        <input type="file" name="image" class="form-control w-100 ">

                    </div>



                </div>
                <div class="col-lg-12 d-flex justify-content-center p-4">
                    <button type="submit" class="donate-btn" style="width: 20%;">SIGNUP</button>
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