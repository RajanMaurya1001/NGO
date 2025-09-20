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
                                    <th>Email</th>
                                    <th>Password</th>
                                    <th>Conform Password</th>
                                    <th>Roll</th>
                                    <th>Profile Pic</th>
                                    <th>Created_At</th>
                                    <th>Action</th>
                                    <th>Action</th>

                                </tr>
                            </thead>
                            <?php
                            $sql = "select * from user_reg";
                            $data = mysqli_query($conn, $sql);
                            if (mysqli_num_rows($data) > 0) {
                                while ($record = mysqli_fetch_assoc($data)) {
                            ?>
                                    <tbody>
                                        <tr>
                                            <td><?= $record['id'] ?></td>
                                            <td><?= $record['name'] ?></td>
                                            <td><?= $record['email'] ?></td>
                                            <td><?= $record['password'] ?></td>
                                            <td><?= $record['c_password'] ?></td>
                                            <td><?= $record['roll_as'] ?></td>
                                            <td><img width="50px" height="50px" src="user_images/<?= $record['image'] ?>" alt=""></td>
                                            <td><?= $record['created_At'] ?></td>


                                            <td><a href="registrationDelete.php?id= <?= $record['id'] ?>" class="">Delete</a></td>
                                            <td><a href="registrationUpdate.php?id<?= $record['id'] ?>" class="">Update(N/A)</a></td>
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