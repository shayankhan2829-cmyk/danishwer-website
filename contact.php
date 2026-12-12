<?php
// Sends the contact form to the Danishwer inbox. Runs on the cPanel hosting.
$to = 'danishweredu@gmail.com';

$wantsJson = isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false;
function reply($ok, $code, $wantsJson) {
    http_response_code($code);
    if ($wantsJson) {
        header('Content-Type: application/json');
        echo json_encode(['ok' => $ok]);
    } else {
        header('Location: contact.html?sent=' . ($ok ? '1' : '0'), true, 303);
    }
    exit;
}
function field($name, $max) {
    $v = isset($_POST[$name]) && is_string($_POST[$name]) ? trim($_POST[$name]) : '';
    return substr($v, 0, $max);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') reply(false, 405, $wantsJson);
// Hidden field that people never see. Bots fill it in.
if (field('website', 200) !== '') reply(true, 200, $wantsJson);

$name    = str_replace(["\r", "\n"], ' ', field('name', 100));
$email   = field('email', 150);
$phone   = str_replace(["\r", "\n"], ' ', field('phone', 40));
$message = field('message', 4000);

if ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) reply(false, 422, $wantsJson);

$body = "Name: $name\nEmail: $email\nPhone: " . ($phone !== '' ? $phone : 'not given') . "\n\n$message\n";
$headers = "From: Danishwer Website <no-reply@danishwer.com>\r\n"
         . "Reply-To: $email\r\n"
         . "Content-Type: text/plain; charset=UTF-8\r\n";

$sent = mail($to, 'Website message from ' . $name, $body, $headers);
reply($sent, $sent ? 200 : 500, $wantsJson);
