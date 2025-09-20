<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location:../login.php");
}
include '../config.php';
?>



<?php
include 'layout/header.php';
?>

<?php
include 'layout/sidebar.php';
?>

<?php
include('layout/second-header.php');
?>



<!-- MAIN CONTENT-->
<div class="main-content">
    <div class="section__content section__content--p30">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6">
                </div>
            </div>
            <div class="row m-t-30">
                <div class="col-md-12">
                    <!-- DATA TABLE-->


                    <div class="table-responsive m-b-40">

                        <table class="table table-borderless table-data3">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Name</th>
                                    <th>Gender</th>
                                    <th>Date Of Birth</th>
                                    <th>Mobile Number.</th>
                                    <th>Email</th>
                                    <th>Aadhar Number</th>
                                    <th>Profession</th>
                                    <th>Blood Group</th>
                                    <th>Document Id</th>
                                    <th>State</th>
                                    <th>District</th>
                                    <th>Pin Code</th>
                                    <th>Address</th>
                                    <th>Member Image</th>
                                    <th>Document Id</th>
                                    <th>Other Doucument</th>
                                    <th>created_At</th>
                                    <th>Action</th>
                                    <th>Action</th>

                                </tr>
                            </thead>
                            <?php
                            $sql = "select * from memberapply_data";
                            $data = mysqli_query($conn, $sql);
                            if (mysqli_num_rows($data) > 0) {
                                while ($row = mysqli_fetch_assoc($data)) {
                            ?>
                                    <tbody>
                                        <tr>
                                            <td><?= $row['id'] ?></td>
                                            <td><?= $row['name'] ?></td>
                                            <td><?= $row['gender'] ?></td>
                                            <td><?= $row['dob'] ?></td>
                                            <td><?= $row['number'] ?></td>
                                            <td><?= $row['email'] ?></td>
                                            <td><?= $row['aadhar_number'] ?></td>
                                            <td><?= $row['profession'] ?></td>
                                            <td><?= $row['blood_group'] ?></td>
                                            <td><?= $row['document'] ?></td>
                                            <td><?= $row['state'] ?></td>
                                            <td><?= $row['district'] ?></td>
                                            <td><?= $row['pin_code'] ?></td>
                                            <td><?= $row['address'] ?></td>
                                            <td><img width="50px" height="50px" src="memberProfile_images/<?= $row['image'] ?>" alt=""></td>
                                            <td><img width="50px" height="50px" src="memberDoc_images/<?= $row['document_image'] ?>" alt=""></td>
                                            <td><img width="50px" height="50px" src="memberOtherDoc_images/<?= $row['otherDoc_image'] ?>" alt=""></td>
                                            <td><?= $row['created_At'] ?></td>
                                            <td><a href="memberDelete.php?id= <?= $row['id'] ?>" class="">Delete</a></td>
                                            <td><a href="registrationUpdate.php?id<?= $row['id'] ?>" class="">Update(N/A)</a></td>
                                        </tr>
                                    </tbody>
                            <?php
                                }
                            }
                            ?>
                        </table>

                    </div>
                    <!-- END DATA TABLE-->
                </div>
            </div>
        </div>
    </div>
</div>
</div>

</div>

<?php
include 'layout/footer.php';
?>