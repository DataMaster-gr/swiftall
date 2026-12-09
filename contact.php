<?php
// Swift All - φόρμα επικοινωνίας. Ορίστε το email παραλήπτη πριν τη δημοσίευση.
const TO = 'info@example.gr';          // email της επιχείρησης
const FROM = 'no-reply@example.gr';    // διεύθυνση του ίδιου του domain

header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo '{"ok":false}'; exit; }
if (!empty($_POST['website'])) { echo '{"ok":true}'; exit; } // honeypot

$clean = fn($k, $n = 200) => trim(mb_substr(str_replace(["\r", "\n"], ' ', strip_tags($_POST[$k] ?? '')), 0, $n));
$name = $clean('name'); $phone = $clean('phone', 40); $email = $clean('email', 120); $topic = $clean('topic', 60);
$msg = trim(mb_substr(strip_tags($_POST['message'] ?? ''), 0, 4000));

if ($name === '' || $phone === '' || $msg === '' || ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL))) {
  http_response_code(422); echo '{"ok":false}'; exit;
}

$subject = '=?UTF-8?B?' . base64_encode("Νέο μήνυμα από το site: $topic") . '?=';
$body = "Όνομα: $name\nΤηλέφωνο: $phone\nEmail: $email\nΘέμα: $topic\n\n$msg\n";
$headers = "From: Swift All <" . FROM . ">\r\nContent-Type: text/plain; charset=UTF-8\r\n";
if ($email !== '') $headers .= "Reply-To: $email\r\n";

$ok = mail(TO, $subject, $body, $headers);
http_response_code($ok ? 200 : 500);
echo json_encode(['ok' => $ok]);
