<?php
// Basic PHP mail function
$to = "mabdullah.webtech@gmail.com"; // Who you're sending to
$subject = "Test Email from Your Website";
$message = "Hello, this is a test email sent from your website!";
$headers = "From: star@getgiveawayproducts.com\r\n";
$headers .= "Reply-To: star@getgiveawayproducts.com\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Send the email
if(mail($to, $subject, $message, $headers)) {
    echo "Email sent successfully!";
} else {
    echo "Failed to send email.";
}
?>