<?php
include 'config.php';
include('layout/header.php');

if (isset($_SESSION['login'])) {
    if ($_SESSION['role'] == 1)
        header('Location:admin/admin.php');
    else
        header('Location:index.php');
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "Select * from user_reg where email='$email' and password ='$password'";
    $result =  mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['login'] = $email;
        $_SESSION['role'] = $row['roll_as'];
        if ($row['roll_as'] == 0) {
            echo "<script>
        alert('Login Succesfully');
        window.location.href = 'index.php';
        </script>";
        } elseif ($row['roll_as'] == 1) {
            echo "<script>
        window.location.href = 'admin/admin.php';
        </script>";
        } else {
            echo "<script>
        alert('Email or Password Incorrect');
        window.location.href = 'login.php';
        </script>";
        }
    }
}
?>


<main>
    <!-- For Vollenteer Form start -->
    <section>

        <div class="container my-5">

            <form action="" class="form-outer" method="post">
                <div class="container text-center mt-2 d-flex justify-content-center">
                    <h1 class="header-heading" style="width: 20%;">USER LOGIN</h1>
                </div>

                <div class="row d-flex justify-content-center">
                    <div class="col-lg-8 py-3">
                        <label for="" class="donate-label fw-semibold">Email:</label>
                        <input type="text" name="email" class="donate-inp" placeholder="Email">
                    </div>
                    <div class="col-lg-8 py-3">
                        <label for="" class="donate-label fw-semibold">Password:</label>
                        <input type="text" name="password" class="donate-inp" placeholder="Password">
                    </div>


                </div>
                <div class="col-lg-12 d-flex justify-content-center p-5">
                    <button type="submit" class="donate-btn" style="width: 15%;">LOGIN</button>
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