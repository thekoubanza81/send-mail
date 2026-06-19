<?php
    if (isset($_POST['submit'])) {
        if (!empty($_POST['email']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            $email = $_POST['email'];

            $subject = 'Account confirmation';
            $message = 'Your account have been verified successfully ! Login now !';
            $header = "MIME-Version:1.0\n";
            $header .= "From:'Sendmail'<koubanzaelisee@gmail.com>";
            $header .= "Content-Type: text/html; charset='utf-8'";
            $header .= "Content-Transfer-Encoding: 8bit";
            mail($email, $subject, $message, $header);
            
        } else {
            die('Please fill a valid email address !');
        }
    }
?>