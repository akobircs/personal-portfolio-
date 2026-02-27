<?php
function clean_line($s) {
  $s = trim((string)$s);
  $s = str_replace(["\r\n", "\r", "\n"], " ", $s);
  $s = preg_replace('/\s+/', ' ', $s);
  return $s;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("Location: index.php#contact");
  exit;
}

$honeypot = $_POST["website"] ?? "";
if (!empty($honeypot)) { http_response_code(400); echo "Spam detected."; exit; }

$name    = clean_line($_POST["name"] ?? "");
$email   = clean_line($_POST["email"] ?? "");
$subject = clean_line($_POST["subject"] ?? "");
$message = trim((string)($_POST["message"] ?? ""));

if ($name === "" || $email === "" || $subject === "" || $message === "") {
  http_response_code(400); echo "Please fill in all fields."; exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  http_response_code(400); echo "Invalid email."; exit;
}
if (mb_strlen($message) > 2000) {
  http_response_code(400); echo "Message too long."; exit;
}

$time = date("Y-m-d H:i:s");
$ip = $_SERVER["REMOTE_ADDR"] ?? "unknown";

$entry =
"----\n" .
"Time: {$time}\n" .
"IP: {$ip}\n" .
"Name: {$name}\n" .
"Email: {$email}\n" .
"Subject: {$subject}\n" .
"Message:\n{$message}\n\n";

$file = __DIR__ . "/messages.txt";
if (!is_dir($dir)) mkdir($dir, 0755, true);

$fp = fopen($file, "a");
if (!$fp) { http_response_code(500); echo "Server error: cannot save message."; exit; }

flock($fp, LOCK_EX);
fwrite($fp, $entry);
flock($fp, LOCK_UN);
fclose($fp);

header("Location: index.php#contact");
exit;