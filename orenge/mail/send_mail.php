
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'Exception.php';
require 'PHPMailer.php';
require 'SMTP.php';

function sendBookingMail($email,$username,$room_name,$date){

$mail = new PHPMailer(true);

try {

$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;

$mail->Username = 'sanjaypersonal031@gmail.com';
$mail->Password = 'evzg rdel aovf dpko';

$mail->SMTPSecure = 'tls';
$mail->Port = 587;

$mail->setFrom('yourgmail@gmail.com','Orange Booking System');
$mail->addAddress($email,$username);

$mail->Subject = "Meeting Room Booking Confirmation";

$mail->Body = "
Hello $username,

Your booking has been confirmed.

Room : $room_name
Date : $date

Thank you
Orange Meeting Room System
";

$mail->send();

} catch (Exception $e) {

echo "Mail Error: ".$mail->ErrorInfo;

}

}
?>
```
