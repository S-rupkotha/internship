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
                    if (isset($_POST["btnLogin"])) {
                        $username = $_POST["username"];
                        $pass = $_POST["upass"];

                        $usql = "select * from cv_user where u_user = '$username' and 
                        u_pass = '$pass'";
                        $u_result = $conn->query($usql);
                        $u_count = $u_result->num_rows;

                        if ($u_count == 1) {
                            $urows = $u_result->fetch_assoc();
                            $_SESSION["login"] = true;
                            $_SESSION["uname"] = $urows["u_name"];
                            $_SESSION["uslug"] = $urows["u_slug"];
                            header("location: admin/index.php");
                        } else {
                            echo "<div class='alert alert-danger' role='alert'>
                            A simple danger alert—check it out!
                            </div>";
                        }
                    }
                    ?>

                    <div class="card">
                        <div class="card-body">
                            <form action="" method="post">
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
                                <button type="submit" name="btnLogin" class="btn btn-primary">Submit</button>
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
<!-- sam was sad but samsung -->