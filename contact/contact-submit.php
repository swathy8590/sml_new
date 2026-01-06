<?php
// contact-submit.php
header('Content-Type: application/json; charset=utf-8');

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    exit;
}

// Get inputs safely
$name    = strip_tags(trim($_POST["name"] ?? ""));
$email   = filter_var(trim($_POST["email"] ?? ""), FILTER_SANITIZE_EMAIL);
$phone   = strip_tags(trim($_POST["phone"] ?? ""));
$message = strip_tags(trim($_POST["message"] ?? ""));

// Basic validation
if (empty($name) || empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['status' => 'error', 'message' => 'Please provide a valid name and email.']);
    exit;
}

// Prepare email
$to = "form@smiligne.com"; // change to your actual recipient
$subject = "New Contact Form Submission from $name";
$body    = "Name: $name\nEmail: $email\nPhone: $phone\n\nMessage:\n$message";

// Use site-owned From address to avoid rejection
$headers  = "From: Smiligne Contact Form <no-reply@smiligne.com>\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Send email
$sent = mail($to, $subject, $body, $headers);

if ($sent) {
    echo json_encode(['status' => 'success', 'message' => '✅ Thank you! Your message has been sent successfully.']);
} else {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => '❌ Sorry, we couldn’t send your message. Please try again later.']);
}
exit;
