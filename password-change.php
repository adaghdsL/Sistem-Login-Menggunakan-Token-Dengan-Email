<?php 
session_start();

// if(isset($_SESSION['authenticated'])) {
//     $_SESSION['status'] = "You are already logged in";
//     header("Location: dashboard.php");
//     exit(0);
// }

$page_title = "Password change update ";
include ('include/header.php');
include ('include/navbar.php');
?>

<div class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                    
                <?php
                if(isset($_SESSION['status'])) {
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
                        <h5>change password</h5>
                    </div>
                    <div class="card-body">
                        <form action="password_reset_code.php" method="POST">
                            <input type="hidden" name="password_token" value = "<?php if(isset($_GET['token'])) {echo $_GET['token'];} ?>">
                            <div class="form-group mb-3">
                                <label for="">Email Address</label>
                                <input type="email" name="email" value="<?php if(isset($_GET['email'])) {echo $_GET['email'];} ?>"class="form-control" placeholder="Enter Email Address" required />
                            </div>
                            <div class="form-group mb-3">
                                <label for="">New Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Enter new password" required />
                            </div>
                            <div class="form-group mb-3">
                                <label for="">Confirm password</label>
                                <input type="text" name="confirm_password" class="form-control" placeholder="Confirm your password" required />
                            </div>
                            <div class="form-group mb-3">
                                <button type="submit" name="password_update" class="btn btn-success w-100">update Password</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include ('include/footer.php');?>
