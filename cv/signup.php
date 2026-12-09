<?php
session_start();
include'dbconnection.php';

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign up page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
</head>

<body>
    <section>
        <div class="container">
            <div class="row mt-5 justify-content-center">
                <div class="col-md-5">

                    <?php
                    if (isset($_POST["btnSignUp"])) {
                        $uname = $_POST["uname"];
                        $pass = $_POST["upass"];
                        $uphone = $_POST["uphone"];
                        $uemail = $_POST["uemail"];
                        $username = $_POST["username"];
                        $ustatus = "active";
                        $uslug = uniqid();

                        $usql = "
                            insert into cv_user (u_name, u_phone, u_email, u_user, u_pass, u_status, u_slug) values
                            ('$uname','$uphone','$uemail','$username','$pass','$ustatus','$uslug');
                            ";
                        $uresult = $conn->query($usql);

                        if ($uresult) {
                            echo '<div class="alert alert-success" role="alert">
                                    From operation successful!
                                    </div>';
                        } else {
                            echo '<div class="alert alert-danger" role="alert">
                                Form submission failed!
                                </div>';
                        }

                    }
                    ?>

                    <div class="card">
                        <div class="card-body">
                            <form action="" method="post">
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Name</label>
                                    <input type="text" class="form-control" name="uname" placeholder="Enter your name">
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Phone</label>
                                    <input type="number" class="form-control" placeholder="Enter your phone number"
                                        name="uphone">
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Email</label>
                                    <input type="email" class="form-control" placeholder="Enter your email address"
                                        name="uemail">
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Username</label>
                                    <input type="text" class="form-control" placeholder="Crate a username"
                                        name="username">
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Password</label>
                                    <input type="password" class="form-control" placeholder="Create a strong password"
                                        name="upass">
                                </div>
                                <button type="submit" name="btnSignUp" class="btn btn-primary">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu"
        crossorigin="anonymous"></script>
</body>

</html>