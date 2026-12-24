<?php
header('Content-Type: text/plain; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo 'Invalid request method.';
  exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $subject === '' || $message === '') {
  http_response_code(422);
  echo 'Please complete all required fields.';
  exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  http_response_code(422);
  echo 'Please enter a valid email address.';
  exit;
}

// Prevent email header injection.
foreach ([$name, $email, $subject] as $field) {
  if (preg_match("/[\r\n]/", $field)) {
    http_response_code(400);
    echo 'Invalid form value.';
    exit;
  }
}

$receiving_email_address = 'senaittamira@gmail.com';
$email_subject = 'Portfolio message: ' . $subject;
$email_body = "You received a new message from your portfolio website.\n\n"
  . "Name: " . $name . "\n"
  . "Email: " . $email . "\n"
  . "Subject: " . $subject . "\n\n"
  . "Message:\n" . $message . "\n";

$headers = "From: Portfolio Website <no-reply@" . ($_SERVER['SERVER_NAME'] ?? 'localhost') . ">\r\n";
$headers .= "Reply-To: " . $email . "\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

if (mail($receiving_email_address, $email_subject, $email_body, $headers)) {
  echo 'OK';
} else {
  http_response_code(500);
  echo 'The email could not be sent. Please try again later.';
}
