<?php
declare(strict_types=1);
require __DIR__ . '/db.php';
function field(string $key, int $max = 3000): string { return mb_substr(trim((string)($_POST[$key] ?? '')), 0, $max); }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: contact.html'); exit; }
$name=field('name',120); $email=field('email',254); $subject=field('subject',40); $message=field('message',3000);
$subjects=['','volunteer','donation','programs','events','other'];
if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || $message==='' || !in_array($subject,$subjects,true)) { http_response_code(422); exit('Please check the required fields and try again. Use your browser Back button to return to the form.'); }
$stmt=$pdo->prepare('INSERT INTO contact_messages (name,email,subject,message) VALUES (:name,:email,:subject,:message)');
$stmt->execute(['name'=>$name,'email'=>$email,'subject'=>$subject,'message'=>$message]);
header('Location: success.html?type=contact'); exit;
