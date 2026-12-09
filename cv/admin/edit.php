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


    <!-- Form Start -->
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4 justify-content-center">
            <div class="col-sm-12 col-xl-6">
                <?php
                if(isset($_POST['save'])){

                    $pname=$_POST['pname'];
                     $pdes=$_POST['pdes'];
                      $furl=$_POST['furl'];
                       $turl=$_POST['turl'];
                        $lurl=$_POST['lurl'];
                         $iurl=$_POST['iurl'];

                         $pname=$conn->real_escape_string($pname);
                         $pdes=$conn->real_escape_string($pdes);
                         $furl=$conn->real_escape_string($furl);
                         $turl=$conn->real_escape_string($turl);
                         $lurl=$conn->real_escape_string($lurl);
                         $iurl=$conn->real_escape_string($iurl);

                         $psql="update cv_personal
                         set
                         ps_name='$pname',
                         ps_des='$pdes',
                         ps_furl='$furl',
                         ps_turl='$turl',
                         ps_lurl='$lurl',
                         ps_iurl='$iurl',
                         where ps_slug='$eid'";

                        $psql="insert into
                        cv_personal
                        (ps_name,ps_des,ps_img,ps_furl,ps_turl,ps_lurl,ps_iurl,ps_status,ps_slug	)values
                        ('$pname','$pdes','$upload_img','$furl','$turl','$lurl','$iurl','$pstatus','$pslug')";

                        $presult=$conn->query($psql);

                        if($presult){
                            move_uploaded_file($pimage_tmp,$upload_img);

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
                <?php
                $esql="select *from cv_personal where ps_slug='$eid'";
                $eresult=$conn->query($esql);
                $erow=$eresult->fetch_assoc();

                ?>
                <div class="bg-secondary rounded h-100 p-4">
                    <form action="" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" Name="pname" value="<?php echo $erow['ps_name'];?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Designation</label>
                            <input type="text" class="form-control" placeholder="Enter Desination" name="pdes"value="<?php echo $erow['ps_des'];?>">>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image</label>
                            <input type="file" class="form-control" Name="pimage">
                        </div> 

                        <div class="mb-3">
                            <label class="form-label">Facebook</label>
                            <input type="text" class="form-control" placeholder="Enter Facebook" name="furl"value="<?php echo $erow['ps_furl'];?>">>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Twitter</label>
                            <input type="text" class="form-control" placeholder="Enter Twitter" name="turl"value="<?php echo $erow['ps_turl'];?>">>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Linkedin</label>
                            <input type="text" class="form-control" placeholder="Enter Linkedin" name="lurl"value="<?php echo $erow['ps_lurl'];?>">>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Instagram</label>
                            <input type="text" class="form-control" placeholder="Enter Instagram" name="iurl"value="<?php echo $erow['ps_iurl'];?>">>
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
                                         <th scope="col">Action</th>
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
                                                    <td>$Action</td>
                                                    <td>
                                                    <a href="status.php?pid=<?php $prows['ps_status'];?>"><i class='fas fa-toggle-off'></i></a>`
                                                    <a href='edit.php'><i class='fas fa-edit'></i></a>
                                                    <a href='delete.php'><i class='fas fa-trash'></i></a>
                                                    </td>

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