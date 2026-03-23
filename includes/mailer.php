<?php
// includes/mailer.php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/autoload.php';

function sendResetEmail($toEmail, $code) {
    $mail = new PHPMailer(true);
    try {
        // Server settings
        $mail->SMTPDebug = 0; 
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'oritsetimenyin.kunu@eng.uniben.edu'; // Correct User's Gmail
        $mail->Password   = 'ydlwvhyayfihigtq';                  // App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;         // Port 465 uses SMTPS
        $mail->Port       = 465;

        // Recipients
        $mail->setFrom('oritsetimenyin.kunu@eng.uniben.edu', 'Weburea Agency Moderator App');
        $mail->addAddress($toEmail);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Password Reset Code - Weburea Agency';
        
        $mail->Body    = "
            <div style='font-family: sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e2e8f0; border-radius: 10px;'>
                <h2 style='color: #f97316;'>Password Reset Request</h2>
                <p>Hello,</p>
                <p>You requested a password reset for your Weburea Agency Moderator account. Use the code below to proceed:</p>
                <div style='background: #fff7ed; padding: 20px; text-align: center; border-radius: 10px; margin: 20px 0;'>
                    <span style='font-size: 32px; font-weight: bold; letter-spacing: 5px; color: #f97316;'>$code</span>
                </div>
                <p>This code will expire in 10 minutes.</p>
                <p>If you did not request this, please ignore this email.</p>
                <hr style='border: 0; border-top: 1px solid #e2e8f0; margin: 20px 0;'>
                <p style='font-size: 12px; color: #64748b;'>&copy; <?php echo date('Y'); ?> Weburea Agency. All rights reserved.</p>
            </div>
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Mailer Error: " . $mail->ErrorInfo);
        return "Mailer Error: " . $mail->ErrorInfo;
    }
}
?>