<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: grant.php");
    exit;
}

function clean_input($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

$full_name = clean_input($_POST["full_name"] ?? "");
$organization_name = clean_input($_POST["organization_name"] ?? "");
$email = clean_input($_POST["email"] ?? "");
$phone = clean_input($_POST["phone"] ?? "");
$message = clean_input($_POST["message"] ?? "");

if (empty($full_name) || empty($organization_name) || empty($email) || empty($phone) || empty($message)) {
    echo "<script>alert('Please fill all required fields.'); window.history.back();</script>";
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Please enter a valid email address.'); window.history.back();</script>";
    exit;
}

/* LOG CHECK - Is se pata chalega form submit ho raha hai */
$log_dir = __DIR__ . "/logs";

if (!is_dir($log_dir)) {
    mkdir($log_dir, 0755, true);
}

$log_file = $log_dir . "/grant-form-submissions.txt";

$log_data = "
========================================
Date: " . date("Y-m-d H:i:s") . "
Full Name: $full_name
Organization Name: $organization_name
Email Address: $email
Phone Number: $phone
Message:
$message
========================================

";

file_put_contents($log_file, $log_data, FILE_APPEND);

/* EMAIL SEND */
$to = "grants@elevatesnp.org";
$subject = "New Grant Management Form Submission";

$email_body = "
New Grant Management Form Submission

Full Name: $full_name
Organization Name: $organization_name
Email Address: $email
Phone Number: $phone

Message:
$message
";

$headers = "From: Website Form <no-reply@elevatesnp.org>\r\n";
$headers .= "Reply-To: $email\r\n";

if (mail($to, $subject, $email_body, $headers)) {
    echo "<script>alert('Thank you! Your message has been sent successfully.'); window.location.href='grant.php';</script>";
} else {
    echo "<script>alert('Form submitted, but email failed. Please check SMTP/mail settings.'); window.location.href='grant.php';</script>";
}
?>