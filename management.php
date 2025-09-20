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
        <button class="header-btn">Management Team</button>
        <div class="search-box my-4" style="width: 60%; margin: auto;">
            <input type="text" class="form" placeholder="Search Here">
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="profile-box">
                    <img src="images/members1.jpeg" alt="Profile 1">
                    <h5>स्व. पंडित श्री सत्यदेव मिश्रा जी</h5>
                    <p>मुख्य संस्थापक</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="profile-box">
                    <img src="images/members2.jpeg" alt="Profile 2">
                    <h5>योगाचार्य हिन्दू सम्राट पंडित विशाल मिश्रा</h5>
                    <p>संस्थापक, राष्ट्रीय कार्यकारिणी अध्यक्ष एवं रोजगार प्रभारी अखण्ड भारत</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="profile-box">
                    <img src="images/members3.jpeg" alt="Profile 3">
                    <h5>ऋषि खत्री बाबा</h5>
                    <p>राष्ट्रीय अध्यक्ष अखण्ड भारत</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="profile-box">
                    <img src="images/members4.jpeg" alt="Profile 4">
                    <h5>प्रियाप्रियांका</h5>
                    <p>पर्सनल सचिव एवं संस्थापक सदस्य</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="profile-box">
                    <img src="images/members1.jpeg" alt="Profile 5">
                    <h5>हिन्दुरत्न रविन्द्र नाथ त्रिपाठी</h5>
                    <p>राष्ट्रीय प्रधान महासचिव (मुख्य प्रकोष्ठ) अखण्ड भारत</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="profile-box">
                    <img src="images/members1.jpeg" alt="Profile 6">
                    <h5>हिन्दुरत्न शम्भू दयाल शर्मा</h5>
                    <p>राष्ट्रीय संभाग प्रभारी (मुख्य प्रकोष्ठ) अखण्ड भारत</p>
                </div>
            </div>
        </div>
    </div>
    <!-- maanagement section  end -->

</main>
<?php
include 'layout/footer.php';
?>