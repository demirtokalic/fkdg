<?php
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['ok'=>false]); exit; }
if (!empty($_POST['website'] ?? '')) { echo json_encode(['ok'=>true]); exit; }
$name=trim(substr($_POST['name'] ?? '',0,120));
$email=trim(substr($_POST['email'] ?? '',0,160));
$phone=trim(substr($_POST['phone'] ?? '',0,80));
$service=trim(substr($_POST['service'] ?? '',0,120));
$location=trim(substr($_POST['location'] ?? '',0,120));
$message=trim(substr($_POST['message'] ?? '',0,2000));
if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL)) { http_response_code(422); echo json_encode(['ok'=>false,'message'=>'Bitte Name und gültige E-Mail angeben.']); exit; }
$to='mvisic@web.de'; // bei Bedarf ändern
$subject='Neue Website-Anfrage – Farbkönige & Domke';
$body="Name: $name\nE-Mail: $email\nTelefon: $phone\nLeistung: $service\nOrt: $location\n\nNachricht:\n$message\n";
$headers="From: Website <noreply@farbkoenige-domke.de>\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8\r\n";
$ok=@mail($to,$subject,$body,$headers);
if($ok){ echo json_encode(['ok'=>true]); } else { http_response_code(500); echo json_encode(['ok'=>false,'message'=>'Versand derzeit nicht möglich. Bitte rufen Sie uns an.']); }
