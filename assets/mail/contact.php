<?php

// Security: Reject if not POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	http_response_code(405);
	exit;
}

if (!defined("PHP_EOL")) define("PHP_EOL", "\r\n");

// ========== CONFIGURATION ==========
// Email configuration - move to environment variable or config file
$address = getenv('CONTACT_EMAIL') ?: 'pencilbitz@gmail.com';
$e_subject = 'New Contact Form Submission from DH Sparrow';

// ========== SECURITY FUNCTIONS ==========

/**
 * Sanitize user input to prevent XSS
 * @param string $input User input
 * @return string Sanitized input
 */
function sanitizeInput($input) {
	return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email address using PHP built-in filter
 * @param string $email Email to validate
 * @return bool True if valid
 */
function isValidEmail($email) {
	return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Sanitize email for safe use in headers
 * @param string $email Email to sanitize
 * @return string Sanitized email
 */
function sanitizeEmailForHeaders($email) {
	return filter_var($email, FILTER_SANITIZE_EMAIL);
}


// ========== INPUT VALIDATION ==========

$name     = sanitizeInput($_POST['name'] ?? '');
$email    = sanitizeInput($_POST['email'] ?? '');
$phone    = sanitizeInput($_POST['phone'] ?? '');
$comments = sanitizeInput($_POST['comments'] ?? '');

// Validate required fields
if (empty($name)) {
	echo '<div class="alert alert-error">You must enter your name.</div>';
	exit();
}

if (empty($email)) {
	echo '<div class="alert alert-error">You must enter email address.</div>';
	exit();
}

if (!isValidEmail($email)) {
	echo '<div class="alert alert-error">You must enter a valid email address.</div>';
	exit();
}

if (empty($phone)) {
	echo '<div class="alert alert-error">Please fill all fields!</div>';
	exit();
}

if (empty($comments)) {
	echo '<div class="alert alert-error">You must enter your comments.</div>';
	exit();
}


// ========== EMAIL COMPOSITION ==========

$e_body = "You have been contacted by " . $name . ", their additional message is as follows." . PHP_EOL . PHP_EOL;
$e_content = "\"" . $comments . "\"" . PHP_EOL . PHP_EOL;
$e_reply = "Sender Details:" . PHP_EOL;
$e_reply .= "Name: " . $name . PHP_EOL;
$e_reply .= "Email: " . $email . PHP_EOL;
$e_reply .= "Phone: " . $phone;

$msg = wordwrap($e_body . $e_content . $e_reply, 70);

// ========== SECURE EMAIL HEADERS ==========
// Prevent email header injection by properly sanitizing the email address
$safeSenderEmail = sanitizeEmailForHeaders($email);

$headers = "Reply-To: " . $safeSenderEmail . PHP_EOL;
$headers .= "MIME-Version: 1.0" . PHP_EOL;
$headers .= "Content-type: text/plain; charset=utf-8" . PHP_EOL;
$headers .= "Content-Transfer-Encoding: quoted-printable" . PHP_EOL;
$headers .= "X-Originating-IP: [" . htmlspecialchars($_SERVER['REMOTE_ADDR'], ENT_QUOTES, 'UTF-8') . "]" . PHP_EOL;

// ========== SEND EMAIL ==========

if (mail($address, $e_subject, $msg, $headers)) {
	// Email sent successfully
	echo "<div class='alert alert-success'>";
	echo "<h3>Email Sent Successfully.</h3>";
	echo "<p>Thank you <strong>" . $name . "</strong>, your message has been submitted to us.</p>";
	echo "</div>";
} else {
	// Log error for debugging (not shown to user)
	error_log('Contact form mail failed - Recipient: ' . $address . ', Sender: ' . $email);
	echo '<div class="alert alert-error">Error sending email. Please try again later.</div>';
}
