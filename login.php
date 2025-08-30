<?php 
session_start();

if(isset($_SESSION['authenticated']))
{
    $_SESSION['status'] = "You are already logged in";
    header("Location: dashboard.php");
    exit(0);
}

$page_title = "Login Form";
include ('include/header.php');
include ('include/navbar.php');
?>
<div class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                    
                    <?php
                    if(isset($_SESSION['status']))
                    {
                        ?>
                        <div class="alert alert-success">
                            <h5><?= $_SESSION['status'];?></h5>
                            </div>
                        <?php
                        unset($_SESSION['status']);

                    }
                    ?>            
                <div class="card shadow">
                    <div class="card-header">
                        <h5>Login Form</h5>
                    </div>
                    <div class="card-body">
                        <form action="logincode.php" method="POST">
                            <div class="from-group mb-3">
                                <label for="">Email</label>
                                <input type="email" name="email" class="form-control"/>
                            </div>
                            <div class="from-group mb-3">
                                <label for="">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Enter  Password"/>
                            </div>
                            <div class="from-group mb-3">
                                <button type="submit" name="login_now_btn" class="btn btn-primary">Login</button>
                            </div>
                            <a href="password_reset.php"class= "float-end">Forgot Password?</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include ('include/footer.php');?>