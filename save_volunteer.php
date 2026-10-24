<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/db.php';
function field(string $key, int $max = 2000): string {
    $value = trim((string)($_POST[$key] ?? ''));
    return mb_substr($value, 0, $max);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: volunteer.html'); exit; }
$name = field('name', 120); $email = field('email', 254); $phone = field('phone', 30);
$ageRaw = field('age', 3); $interest = field('interest', 40); $availability = field('availability', 30);
$message = field('message', 2000); $agreement = ($_POST['agreement'] ?? '') === 'yes';
$interests = ['education','women','environment','community'];
$availabilities = ['weekdays','weekends','both'];
if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '' || !$agreement || !in_array($interest,$interests,true) || !in_array($availability,$availabilities,true)) {
    http_response_code(422); exit('Please check the required fields and try again. Use your browser Back button to return to the form.');
}
$age = null;
if ($ageRaw !== '') { $ageVal = filter_var($ageRaw, FILTER_VALIDATE_INT); if ($ageVal === false || $ageVal < 16 || $ageVal > 100) { http_response_code(422); exit('Please enter an age between 16 and 100.'); } $age = $ageVal; }
$stmt = $pdo->prepare('INSERT INTO volunteers (name,email,phone,age,interest,availability,message,consent) VALUES (:name,:email,:phone,:age,:interest,:availability,:message,1)');
$stmt->execute(['name'=>$name,'email'=>$email,'phone'=>$phone,'age'=>$age,'interest'=>$interest,'availability'=>$availability,'message'=>$message]);
header('Location: success.html?type=volunteer'); exit;
