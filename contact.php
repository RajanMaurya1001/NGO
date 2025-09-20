<?php

include 'config.php';
include 'layout/header.php';
?>
<hero>
    <div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active" data-bs-interval="1000">
                <img src="images/image-123.webp" class="d-block w-100" alt="..." style="height: 450px;">
            </div>
            <div class="carousel-item" data-bs-interval="1000">
                <img src="images/hero5.jpg" class="d-block w-100" alt="..." style="height: 450px;">
            </div>
            <div class=" carousel-item">
                <img src="images/hero4.jpeg" class="d-block w-100" alt="..." style="height: 450px;">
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
    } else if (empty($_POST['phone'])) {
        echo '<script>
        alert("Phone Field Is required");
        </script>';
    } else if (empty($_POST['message'])) {
        echo '<script>
        alert("Message Field Is required");
        </script>';
    } else {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $message = $_POST['message'];
        $sql = "Insert into contact_data(`name`,`email`,`phone`,`message`) values('$name','$email','$phone','$message')";
        if (mysqli_query($conn, $sql)) {
            echo '<script>
            alert("Data Inserted Succesfully");
            </script>';
        }
    }
}
?>




<main>
    <!-- Contact section  start -->
    <div class="container text-center py-5">
        <h1 class="header-btn">Contact</h1>
    </div>

    <section>
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-5">
                    <p class="con-heading">Get in Touch With Us</p>
                    <h1 class="fw-bold">Contact Us For Any Question !</h1>
                    <p class="pb-3">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Quibusdam iure
                        possimus quod.
                        Accusantium id at voluptate libero a adipisci veritatis magni, doloremque iusto maiores amet
                        harum cumque, ipsa numquam unde?</p>
                    <a href="" class="text-decoration-none con-extra">DETAILS</a>
                </div>
                <div class="col-lg-7">
                    <form action="" class="" method="POST">
                        <input type="text" name="name" placeholder="Name" class="w-100 p-2 mb-3 input-con">
                        <input type="text" name="email" placeholder="Email" class="w-100 p-2 mb-3 input-con">
                        <input type="text" name="phone" placeholder="Phone" class="w-100 p-2 mb-3 input-con">
                        <textarea name="message" id="" placeholder="Message" class="w-100 p-2 mb-3 input-con"></textarea>

                        <button type="submit" class="w-100 p-2 button-con">SEND REQUEST</button>
                    </form>
                </div>
            </div>

        </div>
    </section>
    <section>
        <div class="container">
            <div class="row">
                <div class="col-lg-12 con-details my-5">
                    <div class="row mx-3">
                        <div class="col-lg-3 my-5">
                            <div class="con-address">
                                <div class="location-icon ">
                                    <i class="fas fa-map-marker-alt fa-2x "></i>
                                </div>
                                <p class="fw-semibold text-center px-3 ">
                                    Medical College, Darshan Nagar,
                                    Kushmaha, Ayodhya, Uttar Pradesh<br>
                                    224135
                                </p>
                            </div>
                        </div>
                        <div class="col-lg-3 my-5">
                            <div class="con-address">
                                <div class="location-icon ">
                                    <i class="fas fa-phone-alt fa-2x"></i>

                                </div>
                                <p class="fw-bold text-center px-3 py-5">
                                    5555-666-878
                                </p>
                            </div>

                        </div>
                        <div class="col-lg-3 my-5">
                            <div class="con-address">
                                <div class="location-icon ">
                                    <i class="fas fa-envelope fa-2x"></i>

                                </div>
                                <p class="fw-semibold text-center px-3 py-5">
                                    cherity@gmail.com
                                </p>
                            </div>

                        </div>
                        <div class="col-lg-3 my-5">
                            <div class="con-address">
                                <div class="location-icon ">
                                    <i class="fas fa-globe fa-2x"></i>

                                </div>
                                <p class="fw-semibold text-center px-3 py-5">
                                    www.Cherity.com
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </section>

    <section>
        <div class="container-fluid">
            <div class="row ">

                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3562.5549822318135!2d82.19993847488969!3d26.758573766698703!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399a07d8eb5fd27f%3A0xcfbbc5e4bb9f9b2d!2sTechsima%20Solution%20Private%20Limited!5e0!3m2!1sen!2sin!4v1740684788950!5m2!1sen!2sin"
                    width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>

            </div>
        </div>
    </section>


    <!-- Contact section  end -->

</main>
<?php
include 'layout/footer.php';
?>