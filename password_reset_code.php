<?php 
session_start();
include('dbcon.php');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader (created by composer, not included with PHPMailer)
require 'vendor/autoload.php';

function send_password_reset($get_name, $get_email, $token){
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'tiveydreams@gmail.com'; // ganti dengan emailmu
        $mail->Password   = 'idin xkfe mbtc atjo'; // ganti dengan App Password Gmail
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        //Recipients
        $mail->setFrom('tiveydreams@gmail.com', 'Keamanan Data');
        $mail->addAddress($get_email, $get_name);

        //Content
        $mail->isHTML(true);
        $mail->Subject = 'Password Reset From Keamanan Data';

        $email_template = "
        <h2>Hello $get_name,</h2>
        <p>Click the link below to reset your password:</p>
        <a href='http://localhost/keamanan%20data/password-change.php?token=$token&email=$get_email'>Reset Password</a>";

        $mail->Body = $email_template;

        $mail->send();
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

if(isset($_POST['password_reset_link'])){

    $email = mysqli_real_escape_string($con, $_POST['email']);
    $token = md5(rand());

    $check_email = "SELECT email FROM user WHERE email='$email' LIMIT 1";
    $check_email_run = mysqli_query($con, $check_email);

    if(mysqli_num_rows($check_email_run) > 0){
        $row = mysqli_fetch_array($check_email_run);
        $get_name = $row['name'];
        $get_email = $row['email'];

        $update_token = "UPDATE user SET verify_token='$token' WHERE email='$get_email' LIMIT 1";
        $update_token_run = mysqli_query($con, $update_token);

        if($update_token_run){
            send_password_reset($get_name, $get_email, $token);
             $_SESSION['status'] = "We emailed you a password reset link";
            header("Location: password_reset.php");
            exit(0);
        }
        else{
             $_SESSION['status'] = "something went wrong. Please try again";
            header("Location: password_reset.php");
            exit(0);
        }
    }
    else{
        $_SESSION['status'] = "No Email Found";
        header("Location: password_reset.php");
        exit(0);
    }

}

if(isset($_POST['password_update'])){

    $email = mysqli_real_escape_string($con, $_POST['email']);
    $new_password = mysqli_real_escape_string($con, $_POST['password']);
    $confirm_password = mysqli_real_escape_string($con, $_POST['confirm_password']);
    $token = mysqli_real_escape_string($con, $_POST['password_token']);    

    if(!empty($token)){

        if(!empty($email) && !empty($new_password) && !empty($confirm_password))
        {
            $check_token = "SELECT verify_token FROM user WHERE verify_token='$token' LIMIT 1";
            $check_token_run = mysqli_query($con, $check_token);

            if(mysqli_num_rows($check_token_run) > 0){
                if($new_password === $confirm_password){
                    $new_token = md5(rand())."Raihan Admin";
                    $update_password = "UPDATE user SET password='$new_password' WHERE verify_token='$token'LIMIT 1";
                    $update_password_run = mysqli_query($con, $update_password);

                    if($update_password_run)
                    {
                    $update_to_new_token= "UPDATE user SET verify_token ='$new_token' WHERE verify_token='$token'LIMIT 1";
                    $update_to_new_token_run = mysqli_query($con, $update_to_new_token);


                    $_SESSION['status'] = "Your Password has been updated. You can now login";
                    header("Location: login.php");
                    exit(0);
                    }
                    else{
                    $_SESSION['status'] = "did not update password. something went wrong";
                    header("Location: password-change.php?token=$token&email=$email");
                    exit(0);
                    }
                }else{
                    $_SESSION['status'] = "password and confirm password does not match";
                    header("Location: password-change.php?token=$token&email=$email");
                    exit(0);
                }
            }else{
                $_SESSION['status'] = "invalid token";
                header("Location: password-change.php?token=$token&email=$email");
                exit(0);
            }

        }else{
             $_SESSION['status'] = "All fields are mandatory";
             header("Location: password-change.php?token=$token&email=$email");
            exit(0);
        }

    }else{
        $_SESSION['status'] = "No Token Available";
        header("Location: password-change.php");
        exit(0);
    }
}

?>