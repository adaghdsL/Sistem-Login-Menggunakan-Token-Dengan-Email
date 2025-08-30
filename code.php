<?php
session_start();


include('dbcon.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader (created by composer, not included with PHPMailer)
require 'vendor/autoload.php';

function  sendemail_verify($name, $email, $verify_token)
{
$mail = new PHPMailer(true);
//   $mail->SMTPDebug = 2;   
  $mail->Debugoutput = 'html';                //Enable verbose debug output
//   $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'tiveydreams@gmail.com';                     //SMTP username
    $mail->Password   = 'idin xkfe mbtc atjo';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;        
    
    //Recipients
    $mail->setFrom('emailkamu@gmail.com', $name);
    $mail->addAddress($email);               //Name is optional
    
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Email Verification From Keamanan Data';
    
    $email_template = "
    <h2>Thank you for Registering.</h2>
   <a href='http://localhost/keamanan%20data/verify-email.php?token=$verify_token'>Click Me </a>";


    //Content
    
    $mail->Body    = $email_template;
    $mail->send();
    // echo 'Message has been sent';
}

if(isset($_POST['register_btn']))
{
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'] ?? ($_POST['Email'] ?? '');
    $password = $_POST['password'];

    if (empty($email)) {
        die("Email belum diisi dari form!");
    }
    $verify_token = md5(rand());
    
   #email exist or not
   $check_email_query = "SELECT email FROM user WHERE email='$email' LIMIT 1";
   $check_email_query_run = mysqli_query($con, $check_email_query);

   if(mysqli_num_rows($check_email_query_run) > 0)
    {
        $_SESSION['status'] = "Email Already Exists";
        header("Location: register.php");
   }
   else{
    //insert user / register user
    $query = "INSERT INTO user (name, phone, email, password,verify_token) VALUES ('$name', '$phone', '$email', '$password', '$verify_token')";
    $query_run = mysqli_query($con, $query);


    if($query_run)
    {
        sendemail_verify("$name","$email", "$verify_token");
        $_SESSION['status'] = "Registration Successful. Please Verify Your Email.";
        header("Location: register.php");
        
   }
   else
    {
        $_SESSION['status'] = "Something Went Wrong";
        header("Location: register.php");
   }
}
}
?>
