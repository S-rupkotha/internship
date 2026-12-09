<?php
session_start();
if ($_SESSION["login"] != true) {
    header("location:../login.php");

}
include"../dbconnection.php";
include "page-setup/header.php";
include "page-setup/sidebar.php";
?>


<!-- Content Start -->
<div class="content">

    <?php
    include "page-setup/top-header.php";
    ?>
    <style>
        .form_lable{
            color: #ffffff !important;
        }
    </style>


    <!-- Form Start -->
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4 justify-content-center">
            <div class="col-sm-12 col-xl-6">
                <?php
                if(isset($_POST['save'])){

                    $aname=$_POST['aname'];
                     $adis=$_POST['adis'];
                      $adeg=$_POST['adeg'];
                       $aphone=$_POST['aphone'];
                        $aaddress=$_POST['aaddress'];
                         $abirth=$_POST['abirth'];
                         $aexp=$_POST['aexp'];
                         $aemail=$_POST['aemail'];
                         $afree=$_POST['afree'];

                         $aname=$conn->real_escape_string($aname);
                         $adis=$conn->real_escape_string($adis);
                         $adeg=$conn->real_escape_string($adeg);
                         $aphone=$conn->real_escape_string($aphone);
                         $aaddress=$conn->real_escape_string($aaddress);
                         $abirth=$conn->real_escape_string($abirth);
                         $aexp=$conn->real_escape_string($aexp);
                         $aemail=$conn->real_escape_string($aemail);
                         $afree=$conn->real_escape_string($afree);

                         

                         

                        $astatus='active';
                        $aslug=uniqid();

                        $psql="insert into
                        cv_about
                        (a_name,a_discription,a_degree,a_phone,a_address,a_birth,a_experience,a_email,a_freelance,a_status,a_slug)values
                        ('$aname','$adis','$adeg','$aphone','$aaddress','$abirth','$aexp','$aemail','$afree','$astatus','$aslug')";

                        $presult=$conn->query($psql);

                        if($presult){
                            // move_uploaded_file($pimage_tmp,$upload_img);

                            echo'<div class="alert alert-success" role="alert">
                            Data insert successfully.
                            </div>';
                            }
                        else{
                            
                            echo'<div class="alert alert-success" role="alert">
                            Data not inseart.
                            </div>';
                        }
                }

                ?>
                <div class="bg-secondary rounded h-100 p-4">
                    <form action="" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" placeholder="Enter Name" Name="aname">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" placeholder="Enter Description" name="adis" style="height:150px;"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Degree</label>
                            <input type="text" class="form-control" placeholder="Enter Degree"Name="adeg">
                        </div> 

                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" name="aphone">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" placeholder="Enter Address" name="aaddress">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Birthday</label>
                            <input type="text" class="form-control" placeholder="Enter Birthday" name="abirth">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Experience</label>
                            <input type="text" class="form-control" placeholder="Enter EXperience" name="aexp">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="text" class="form-control" placeholder="Enter Email" name="aemail">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Freelance</label>
                            <input type="text" class="form-control" placeholder="Enter freelance" name="afree">
                        </div>



                        <button type="submit" name="save" class="btn btn-primary">Save</button>
                    </form>
                </div>
            </div>


        </div>
        <!-- Form End -->
         <div class="row pt-4 justify-content-center">
            <div class="col-sm-12 col-xl-6">
                        <div class="bg-secondary rounded h-100 p-4">
                            <h6 class="mb-4">Bordered Table</h6>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col">Image</th>
                                        <th scope="col">Full Name</th>
                                        <th scope="col">Designation</th>
                                        <th scope="col">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $psql="select * from cv_personal";
                                        $presult=$conn->query($psql);
                                        while ($prows=$presult->fetch_assoc()){
                                            $pname=$prows["ps_name"];
                                            $pdes=$prows["ps_des"];
                                            $pimg =$prows["ps_img"];
                                            $pstatus=$prows["ps_status"];
                                            echo "
                                                <tr>
                                                    <td><img src='$pimg' height='60' width='60'/></td>
                                                    <td>$pname</td>
                                                    <td>$pdes</td>
                                                    <td>$pstatus</td>
                                                </tr>
                                            ";
                                        }
                                    ?>
                                    
                                </tbody>
                            </table>
                        </div>
                    </div>
         </div>



    </div>
    <!-- Content End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
</div>

<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="lib/chart/chart.min.js"></script>
<script src="lib/easing/easing.min.js"></script>
<script src="lib/waypoints/waypoints.min.js"></script>
<script src="lib/owlcarousel/owl.carousel.min.js"></script>
<script src="lib/tempusdominus/js/moment.min.js"></script>
<script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
<script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

<!-- Template Javascript -->
<script src="js/main.js"></script>
</body>

</html>