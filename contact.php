<?php
/**
 * Thuso Dental — contact form handler
 * ------------------------------------
 * Works on Xneelo shared hosting (which supports PHP's built-in mail()).
 * Upload this file to the same folder as index.html on your Xneelo hosting.
 *
 * SETUP: change the two values below before uploading.
 */

// 1. The mailbox that should receive enquiries. Use an address on your own
//    domain (e.g. bookings@thusodental.co.za) — set this mailbox up first
//    in your Xneelo cPanel / email manager.
$recipient = "bookings@thusodental.co.za";

// 2. The name shown to you as the sender in your inbox.
$siteName = "Thuso Dental Website";

// ---- No need to edit anything below this line ----

function clean($value) {
    return htmlspecialchars(trim($value ?? ""), ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("This page only accepts form submissions.");
}

$name    = clean($_POST["name"] ?? "");
$email   = clean($_POST["email"] ?? "");
$phone   = clean($_POST["phone"] ?? "");
$message = clean($_POST["message"] ?? "");

if ($name === "" || $email === "" || $message === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    exit("Please fill in your name, a valid email address, and a message, then go back and try again.");
}

$subject = "New enquiry from $name — Thuso Dental website";

$body = "You've received a new enquiry from the Thuso Dental website.\n\n"
      . "Name: $name\n"
      . "Email: $email\n"
      . "Phone: " . ($phone !== "" ? $phone : "Not provided") . "\n\n"
      . "Message:\n$message\n";

// Use a domain address you control as the envelope sender, and set the
// patient's address as Reply-To so you can just hit "reply" in your inbox.
$fromAddress = "no-reply@thusodental.co.za";

$headers  = "From: $siteName <$fromAddress>\r\n";
$headers .= "Reply-To: $name <$email>\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$sent = mail($recipient, $subject, $body, $headers);

if ($sent) {
    header("Content-Type: text/html; charset=UTF-8");
    echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Thanks</title>"
       . "<meta http-equiv='refresh' content='4;url=index.html'>"
       . "<style>body{font-family:sans-serif;background:#EAF0F8;color:#13294B;"
       . "display:flex;align-items:center;justify-content:center;height:100vh;margin:0;text-align:center;}"
       . "div{max-width:420px;padding:32px;}</style></head><body>"
       . "<div><h2>Thank you, " . $name . "</h2>"
       . "<p>Your message has been sent to Thuso Dental. We'll be in touch within one business day. "
       . "You'll be redirected back to the homepage shortly.</p></div></body></html>";
} else {
    http_response_code(500);
    echo "Sorry, something went wrong sending your message. Please call us directly instead.";
}
