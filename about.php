<?php
include 'layout/header.php';
include 'config.php';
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
<main>
    <!-- For Vollenteer Form start -->
    <section>
        <div class="container">
            <div class="row">
                <div class="col-lg-6 py-5">
                    <img src="images/hero5.jpg" alt="" height="330px">
                </div>
                <div class="col-lg-6 py-5">
                    <h4 class="fs-2">About Us</h4>
                    <h3 class="pt-2 fw-normal">Welcome to Welfare Stablished Since 1898</h3>
                    <p class="text-justify pt-3">The Big Oxmox advised her not to do so, because there were
                        thousands of
                        bad
                        Commas, wild
                        Question
                        Marks and devious
                        Semikoli, but the Little Blind Text didn’t listen. She packed her seven versalia, put her
                        initial into the belt and made
                        herself on the way.

                        On her way she met a copy. The copy warned the Little Blind Text, that where it came from it
                        would have been rewritten a
                        thousand times and everything that was left from its origin would be the word "and" and the
                        Little Blind Text should
                        turn around and return to its own, safe country. But nothing the copy said could convince
                        her
                        and so it didn’t take long
                        until a few insidious Copy Writers ambushed her, made her drunk with Longe and Parole and
                        dragged her into their agency,
                        where they abused her for their.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Vollenteer form end -->
    <section>
        <div class="container my-5">
            <div class="row">
                <div class="col-md-4 column dark-orange">
                    <h2>Served Over</h2>
                    <h1>1,432,805</h1>
                    <p>Children in 190 countries in the world</p>
                </div>
                <div class="col-md-4 column light-orange">
                    <h2>Donate Money</h2>
                    <p>Even the all-powerful Pointing has no control about the blind texts.</p>
                    <button class="btn-custom">Donate Now</button>
                </div>
                <div class="col-md-4 column yellow-orange">
                    <h2>Be a Volunteer</h2>
                    <p>Even the all-powerful Pointing has no control about the blind texts.</p>
                    <button class="btn-custom">Be A Volunteer</button>
                </div>
            </div>
        </div>
    </section>
</main>
<?php
include 'layout/footer.php';
?>