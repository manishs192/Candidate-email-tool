<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $status = $_POST['status'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $position = $_POST['position'];

    $subject = "Application Status - $position";

    if ($status == "selected") {
        $message = "Dear $name,\n\n".
                   "We are pleased to inform you that you have been selected for the position of $position.\n\n".
                   "Please reply to this email to confirm your acceptance.\n\n".
                   "Best regards,\nHR Team";
    } else {
        $message = "Dear $name,\n\n".
                   "Thank you for applying for the position of $position.\n\n".
                   "We regret to inform you that we have decided to move forward with other candidates.\n\n".
                   "Best regards,\nHR Team";
    }

    $headers = "From: hr@example.com";

    if (mail($email, $subject, $message, $headers)) {
        echo "<h3>Email sent successfully!</h3>";
    } else {
        echo "<h3>Error sending email. Please try again.</h3>";
    }
}
?>