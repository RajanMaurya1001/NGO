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
    <!-- maanagement section  start -->
    <div class="container text-center mt-5">
        <button class="header-btn">Doanrs List</button>
        <div class="search-box my-4" style="width: 60%; margin: auto;">
            <input type="text" class="form" placeholder="Search Here">
        </div>
    </div>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-4">
                <div class="donate-card d-flex flex-row justify-content-between px-5">
                    <div>
                        <img src="images/members1.jpeg" alt="Profile 1" class="mt-3">
                    </div>
                    <div>
                        <h5>Ivan Jacobson</h5>
                        <p>Donated Just now</p>
                        <p class="donation-amount">$300</p>
                        <p class="cause">Children Needs Food</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="donate-card d-flex flex-row justify-content-between px-5">
                    <div>
                        <img src="images/members1.jpeg" alt="Profile 1" class="mt-3">
                    </div>
                    <div>
                        <h5>Ivan Jacobson</h5>
                        <p>Donated Just now</p>
                        <p class="donation-amount">$300</p>
                        <p class="cause">Children Needs Food</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="donate-card d-flex flex-row justify-content-between px-5">
                    <div>
                        <img src="images/members1.jpeg" alt="Profile 1" class="mt-3">
                    </div>
                    <div>
                        <h5>Ivan Jacobson</h5>
                        <p>Donated Just now</p>
                        <p class="donation-amount">$300</p>
                        <p class="cause">Children Needs Food</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="donate-card d-flex flex-row justify-content-between px-5">
                    <div>
                        <img src="images/members1.jpeg" alt="Profile 1" class="mt-3">
                    </div>
                    <div>
                        <h5>Ivan Jacobson</h5>
                        <p>Donated Just now</p>
                        <p class="donation-amount">$300</p>
                        <p class="cause">Children Needs Food</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="donate-card d-flex flex-row justify-content-between px-5">
                    <div>
                        <img src="images/members1.jpeg" alt="Profile 1" class="mt-3">
                    </div>
                    <div>
                        <h5>Ivan Jacobson</h5>
                        <p>Donated Just now</p>
                        <p class="donation-amount">$300</p>
                        <p class="cause">Children Needs Food</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="donate-card d-flex flex-row justify-content-between px-5">
                    <div>
                        <img src="images/members1.jpeg" alt="Profile 1" class="mt-3">
                    </div>
                    <div>
                        <h5>Ivan Jacobson</h5>
                        <p>Donated Just now</p>
                        <p class="donation-amount">$300</p>
                        <p class="cause">Children Needs Food</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- maanagement section  end -->

</main>
<?php
include 'layout/footer.php';
?>