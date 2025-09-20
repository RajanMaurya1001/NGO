<?php
include 'layout/header.php';
include 'config.php';
?>
<?php
include 'layout/hero.php';
?>


<main>
    <section>
        <div class="container my-5">
            <div class="row my-5 d-flex justify-content-center row-hover">
                <h6 class="text-center fs-1 fw-medium py-1 heading-border">Objective</h6>
            </div>
            <div class="row obj-outer">
                <!-- <div class="col-sm-1"></div> -->

                <?php
                $sql = "Select * from objective_table";
                $result = mysqli_query($conn, $sql);
                if ($row = mysqli_num_rows($result) > 0) {
                    while ($data = mysqli_fetch_assoc($result)) {

                ?>
                        <div class="col-lg-3 col-md-6  col-sm-12 ps-0 py-2" id="padd-start">
                            <a href="#" class="text-decoration-none text-color fs-6 fw-normal ps-0 obj-card1 ">
                                <div class="card d-flex flex-row border-0 cherity-card">
                                    <img src="admin/objective_images/<?= $data['image'] ?>" class="card-img-top my-2" alt="..." style="width: 80px;">
                                    <div class="card-body">
                                        <h5 class="card-title"><?= $data['heading'] ?></h5>
                                        <p class="card-text">
                                            <?= $data['description'] ?>
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </div>
                <?php
                    }
                }
                ?>

            </div>
        </div>
    </section>

    <!-- Fetures Section -->
    <section>
        <div class="container-fluid hero">
            <div class="row">
                <div class="col-lg-1 col-md-1"></div>
                <div class="col-lg-3 col-md-3 col-sm-12 g-4 first-column ">
                    <div class="p-4 text-white member mb-4">
                        <div class="card border-secondary mb-3 card-external " style="max-width: 20rem;">
                            <div class="card-header fs-4 text-center fw-semibold">
                                <a href="#" class="text-decoration-none subtext-color">
                                    Member
                                </a>
                            </div>
                            <div class="card-body text-secondary ms-0 donate">
                                <img src="images/about1.jpeg" class="card-img-top ps-0" alt="..."
                                    style="height: 170px;">
                                <div class="inner-donate">
                                    <img src="images/add.png" alt="" height="70px" class="mt-5 subtext-color pt-4">
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="p-4  text-white member act-member1 ">
                        <div class="card border-secondary mb-3 card-external" style="max-width: 20rem;">
                            <div class="card-header fs-4 text-center fw-semibold">
                                <a href="#" class="text-decoration-none subtext-color">
                                    Donate
                                </a>
                            </div>
                            <div class="card-body text-secondary ms-0 donate">
                                <a href="#" class="">
                                    <img src=" images/hero3.avif" class="card-img-top ps-0" alt="..."
                                        style="height: 170px;">
                                </a>
                                <div class="inner-donate">
                                    <img src="images/heart.png" alt="" height="70px"
                                        class="mt-5 subtext-color pt-3">
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

                <div class="col-lg-4  col-md-4 col-sm-12 g-4">
                    <div class="row activity">

                        <div class="col-lg-3 activity-link">
                            <div class="card border-secondary inner-activity ">
                                <div class="card-body text-secondary fs-2 text-center inner-responsive">
                                    <a href="#"><i class="fa-solid fa-user-plus subtext-color"></i></a>
                                    <a href="#" class="text-decoration-none">
                                        <p class="fs-6 text-center fw-semibold subtext-color">Member Apply</p>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 activity-link">
                            <div class="col-lg-3 activity-link">
                                <div class="card border-secondary inner-activity ">
                                    <div class="card-body text-secondary fs-2 text-center inner-responsive">
                                        <!-- <i class="fa-solid fa-calendar-days subtext-color"></i> -->
                                        <a href="#"><i class="fa-solid fa-calendar subtext-color"></i></a>
                                        <a href="#" class="text-decoration-none">
                                            <p class="  fs-6 text-center fw-semibold subtext-color">Upcoming Event
                                            </p>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 activity-link">
                            <div class="col-lg-3 activity-link">
                                <div class="card border-secondary inner-activity ">
                                    <div class="card-body text-secondary fs-2 text-center inner-responsive">
                                        <a href="#"><i class="fa-solid fa-users subtext-color"></i></a>
                                        <a href="#" class="text-decoration-none">
                                            <p class="fs-6 text-center fw-semibold subtext-color">Management Team
                                            </p>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row activity2 mt-3">
                        <div class="col-lg-3 col-sm-6 col-md-12 activity-link2">
                            <div class="card border-secondary inner-activity2 ">
                                <div class="card-body text-secondary fs-2 text-center inner-responsive">
                                    <a href="#"><i class="fa-solid fa-file-invoice-dollar subtext-color"></i></a>
                                    <a href="#" class="text-decoration-none">
                                        <p class="fs-6 text-center fw-semibold subtext-color">Donate Receipt
                                        </p>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-md-12 activity-link2">
                            <div class="card border-secondary inner-activity2  margin-responsive">
                                <div class=" card-body text-secondary fs-2 text-center inner-responsive">
                                    <a href="#"><i class="fa-solid fa-file  subtext-color"></i></a>
                                    <a href="#" class="text-decoration-none">
                                        <p class="fs-6 text-center fw-semibold subtext-color">Mambership Letter
                                        </p>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-4  text-white recent-act borderr scroll">
                        <h1 class="card-header fs-3 text-center subtext-color Recent-activity">Recent Activity
                        </h1>
                        <video width="100%" height="245px" controls class="video">
                            <source src="video/kingdom of the planet of the apes.mp4" type="video/mp4"
                                style="width: 100%; height: 100%;">
                        </video>
                        <p class="subtext-color fs-5">Lorem ipsum dolor sit amet consectetur adipisicing elit.hello
                            everyone to gave...</p>

                        <img src="images/hero3.jpeg" alt="" width="100%">
                    </div>

                </div>
                <div class="col-lg-3 col-md-4 col-sm-12 g-4 third-column">
                    <div class="p-4  text-white  mb-4">
                        <div class="card border-secondary mb-3 card-external" style="max-width: 20rem;">
                            <div class="card-header fs-4 text-center fw-semibold subtext-color">Recent Activity
                            </div>
                            <div class="card-body text-secondary ms-0">
                                <marquee direction="up" height="160px" scrollamount="4">
                                    <!-- <h5>Scrolling Text from Bottom to Top</h5> -->
                                    <div class="card" style="width: 18rem;">
                                        <ul class="list-group list-group-flush">
                                            <li class="list-group-item"><a href="#" class="text-decoration-none">An
                                                    item</a></li>
                                            <li class="list-group-item"><a href="#" class="text-decoration-none"> A
                                                    second item</a></li>
                                            <li class="list-group-item"><a href="#" class="text-decoration-none">A
                                                    third item</a></li>
                                            <li class="list-group-item">A second item</li>
                                            <li class="list-group-item">A third item</li>
                                            <li class="list-group-item">A third item</li>
                                            <li class="list-group-item">A second item</li>
                                            <li class="list-group-item">A third item</li>
                                            <li class="list-group-item"><a href="#" class="text-decoration-none">An
                                                    item</a></li>
                                            <li class="list-group-item"><a href="#" class="text-decoration-none"> A
                                                    second item</a></li>
                                            <li class="list-group-item"><a href="#" class="text-decoration-none">A
                                                    third item</a></li>
                                        </ul>
                                    </div>

                                </marquee>
                            </div>
                        </div>
                    </div>
                    <div class="p-4  text-white act-member">
                        <div class="card border-secondary mb-3 card-external" style="max-width: 20rem;">
                            <div class="card-header fs-4 text-center fw-semibold subtext-color">Management
                            </div>
                            <div class="card-body text-secondary ms-0">
                                <img src="images/about1.jpeg" class="card-img-top ps-0" alt="..."
                                    style="height: 170px;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-1 col-md-1"></div>


            </div>
        </div>
    </section>

    <!-- Fetures Section end-->


    <!-- slider section start -->
    <section>


        <div class="container  Testimonial-card">
            <div class="row d-flex justify-content-center my-5 row-hover">
                <h6 class="text-center fs-2 py-1 heading-border" style="width: 20%;">New Volunteer</h6>
            </div>
            <div class="row">
                <div class="col-lg-3 outer">
                    <div class="img">
                        <img src="images/about1.jpeg" alt="" height="200px" width="100%">
                    </div>
                    <div class="inner">
                        <h5 class="text">President</h5>
                        <h6 class="subtext">Lorem ipsum dolor sit amet consectetur adipisicing elit. Sunt
                            consectetur obcaecati
                            sapiente architecto esse, magni accusantium inventore laborum
                        </h6>
                    </div>
                </div>
                <div class="col-lg-3 outer">
                    <div class="img">
                        <img src="images/about1.jpeg" alt="" height="200px" width="100%">
                    </div>
                    <div class="inner">
                        <h5 class="text">President</h5>
                        <h6 class="subtext">Lorem ipsum dolor sit amet consectetur adipisicing elit. Sunt
                            consectetur obcaecati
                            sapiente architecto esse, magni accusantium inventore laborum
                        </h6>
                    </div>
                </div>
                <div class=" col-lg-3 outer">
                    <div class="img">
                        <img src="images/about1.jpeg" alt="" height="200px" width="100%">
                    </div>
                    <div class="inner">
                        <h5 class="text">President</h5>
                        <h6 class="subtext">Lorem ipsum dolor sit amet consectetur adipisicing elit. Sunt
                            consectetur obcaecati
                            sapiente architecto esse, magni accusantium inventore laborum
                        </h6>
                    </div>
                </div>

                <div class=" col-lg-3 outer">
                    <div class="img">
                        <img src="images/about1.jpeg" alt="" height="200px" width="100%">
                    </div>
                    <div class="inner">
                        <h5 class="text">President</h5>
                        <h6 class="subtext">Lorem ipsum dolor sit amet consectetur adipisicing elit. Sunt
                            consectetur obcaecati
                            sapiente architecto esse, magni accusantium inventore laborum
                        </h6>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Slider section end -->
    <!-- About Section start -->
    <section>
        <div class="container-fluid  about">
            <div class="row">
                <div class="col-lg-6"></div>
                <div class="col-lg-6 text-center ps-5">
                    <h3 class="fw-bolder py-4 text-justify ">What We Do?</h3>
                    <p class="px-5 mx-5 fw-medium text-justify">Lorem ipsum dolor sit amet consectetur adipisicing
                        elit. Labore eveniet consequuntur et hic voluptatem ea, dolore numquam cumque eos, minima
                        tenetur dolores odit natus fuga aperiam rem magnam unde. Eum.
                        In amet ipsa veniam ratione iure praesentium incidunt eius odio laborum, iste, dolorum fuga
                        animi commodi quaerat voluptatibus itaque ut quae totam beatae ad unde error ab dolores?
                        Tempore, recusandae.
                        Ipsa cupiditate soluta quo corporis aut enim, adipisci molestiae laboriosam ab facilis,
                        vero, error ex ea. Accusamus unde odio vero quisquam quidem consequatur, saepe consectetur
                        culpa, rerum provident sed iure.</p>
                </div>
            </div>

        </div>
    </section>
    <!-- About Section End -->

    <!-- causes section start -->
    <section>
        <div class="container  Testimonial-card g-1">
            <div class="row d-flex justify-content-center my-5 row-hover">
                <h6 class="text-center fs-2 py-1 heading-border" style="width: 18%;">OUR CAUSES</h6>
            </div>
            <div class="row">
                <div class="col-lg-3 outer">
                    <div class="img">
                        <img src="images/hero2.jpeg" alt="" height="200px" width="100%">
                    </div>
                    <div class="inner">
                        <h5 class="text fs-6">Clean Water For The Urban Area</h5>
                        <h6 class="subtext">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Necessitatibus
                            quaerat a dolorum.
                        </h6>
                        <p class=" fw-normal ps-3">Last Donation 1 week ago</p>
                    </div>
                </div>
                <div class="col-lg-3 outer">
                    <div class="img">
                        <img src="images/hero3.avif" alt="" height="200px" width="100%">
                    </div>
                    <div class="inner">
                        <h5 class="text  fs-6">Medical Sector</h5>
                        <h6 class="subtext">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Necessitatibus
                            quaerat a dolorum.
                        </h6>
                        <p class=" fw-normal ps-3">Last Donation 1 week ago</p>
                    </div>
                </div>
                <div class=" col-lg-3 outer">
                    <div class="img">
                        <img src="images/hero1.jpeg" alt="" height="200px" width="100%">
                    </div>
                    <div class="inner">
                        <h5 class="text fs-6">Education Fund For Children</h5>
                        <h6 class="subtext">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Necessitatibus
                            quaerat a dolorum.
                        </h6>
                        <p class=" fw-normal ps-3">Last Donation 3 days ago</p>
                    </div>
                </div>

                <div class=" col-lg-3 outer">
                    <div class="img">
                        <img src="images/hero1.jpeg" alt="" height="200px" width="100%">
                    </div>
                    <div class="inner">
                        <h5 class="text fs-6">Education Fund For Children</h5>
                        <h6 class="subtext">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Necessitatibus
                            quaerat a dolorum.
                        </h6>
                        <p class=" fw-normal ps-3">Last Donation 3 days ago</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Causes section end -->
    <!-- Gallery section start -->
    <section>
        <div class="container my-3">
            <div class="row d-flex justify-content-center my-5 row-hover">
                <h6 class="text-center fs-2 py-1 heading-border" style="width: 13%;">GALLERY</h6>
            </div>

            <div class="row gal py-3">
                <div class="col-lg-3 col-md-4 col-sm-6 mt-3">
                    <img src="images/about1.jpeg" alt="" class="gal-img">
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 mt-3">
                    <img src="images/hero1.jpeg" alt="" class="gal-img">
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 mt-3">
                    <img src="images/hero1.jpeg" alt="" class="gal-img">
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 mt-3">
                    <img src="images/hero1.jpeg" alt="" class="gal-img">
                </div>
                <div class="col-lg-3 mt-3 col-md-4 col-sm-6">
                    <img src="images/hero1.jpeg" alt="" class="gal-img">
                </div>
                <div class="col-lg-3 mt-3 col-md-4 col-sm-6">
                    <img src="images/hero1.jpeg" alt="" class="gal-img">
                </div>
                <div class="col-lg-3 mt-3 col-md-4 col-sm-6">
                    <img src="images/hero1.jpeg" alt="" class="gal-img">
                </div>
                <div class="col-lg-3 mt-3 col-md-4 col-sm-6">
                    <img src="images/hero1.jpeg" alt="" class="gal-img">
                </div>
                <div class="col-lg-3 mt-3 col-md-4 col-sm-6">
                    <img src="images/hero1.jpeg" alt="" class="gal-img">
                </div>
                <div class="col-lg-3 mt-3 col-md-4 col-sm-6">
                    <img src="images/hero1.jpeg" alt="" class="gal-img">
                </div>
                <div class="col-lg-3 mt-3 col-md-4 col-sm-6">
                    <img src="images/hero1.jpeg" alt="" class="gal-img">
                </div>
                <div class="col-lg-3 mt-3 col-md-4 col-sm-6">
                    <img src="images/hero1.jpeg" alt="" class="gal-img">
                </div>
            </div>
        </div>
    </section>
    <!-- Gallery Section end -->
    <!-- For Vollenteer Form start -->
    <section>
        <div class="container">
            <div class="row ">
                <div class="volun-form">
                    <div class="col-lg-6 col-md-12 col-sm-12 py-5 ">
                        <img src="images/hero5.jpg" alt="" class="volun-form-img">
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 py-5 volun-form-inner">
                        <h4 class="pb-2">Be a Volunteer</h4>
                        <input type="text" placeholder="Your Name" class="volun-input">
                        <input type="text" placeholder="Your Eamil" class="volun-input">
                        <textarea name="" placeholder="Message" class="volun-textarea"></textarea>
                        <button type="submit" class="volun-button">Send Message</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Vollenteer form end -->





</main>

<?php
include 'layout/footer.php';
?>