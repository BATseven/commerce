<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';
require 'PHPMailer/Exception.php';

function sendMail($to, $name, $subject, $body) {
    $mail = new PHPMailer(true);
    try {
        // Configuration SMTP Gmail avec débogage
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'binksyao95@gmail.com'; // Remplacez par votre email Gmail
        $mail->Password = 'ibwl xfqv efkj dhvg';   // Remplacez par votre mot de passe d'application
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
        $mail->SMTPDebug = 2; // Activer le débogage pour voir les erreurs (changez à 0 en production)

        // Informations de l'expéditeur et du destinataire
        $mail->setFrom('binksyao95@gmail.com', 'Male-Fashion');
        $mail->addAddress($to, $name);

        // Contenu de l'email
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';
        $mail->Subject = $subject;
        $mail->Body = $body;

        $mail->send();
        return ['success' => true];
    } catch (Exception $e) {
        error_log('Email sending error: ' . $mail->ErrorInfo);
        echo "Erreur d'envoi d'email : " . $mail->ErrorInfo; // Afficher l'erreur pour débogage
        return ['success' => false, 'error' => $mail->ErrorInfo];
    }
}
?>