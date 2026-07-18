<?php
/**
 * Mail Configuration — StepStyle
 * -----------------------------------------------------------------
 * Sends emails (Contact Us messages + New Order notifications)
 * to the store owner's inbox using PHPMailer over Gmail's SMTP server.
 *
 * IMPORTANT — Gmail requires an "App Password", NOT your normal
 * Gmail login password. Steps to generate one:
 *   1. myaccount.google.com/security -> turn ON "2-Step Verification"
 *   2. myaccount.google.com/apppasswords -> create a new App Password
 *   3. Paste that 16-character password below (MAIL_SMTP_PASSWORD)
 * -----------------------------------------------------------------
 */

require_once __DIR__ . '/PHPMailer/Exception.php';
require_once __DIR__ . '/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ---------------------------------------------------------------
// EDIT THESE VALUES
// ---------------------------------------------------------------
// !!! IMPORTANT: Paste YOUR real Gmail address + App Password below.
// This is a fresh copy of the file, so it does NOT contain your
// already-working password — copy it over from your current file
// before uploading this one, or it will stop sending mail.
define('MAIL_SMTP_HOST', 'smtp.gmail.com');
define('MAIL_SMTP_USERNAME', 'nomankhanaptech@gmail.com');   // Your Gmail address (sends the email)
define('MAIL_SMTP_PASSWORD', 'zsve qkfq cuyu ogdd');          // <-- PASTE YOUR REAL 16-CHARACTER APP PASSWORD HERE
define('MAIL_SMTP_PORT', 587);
define('MAIL_FROM_ADDRESS', 'nomankhanaptech@gmail.com');
define('MAIL_FROM_NAME', 'StepStyle Website');
define('MAIL_TO_ADDRESS', 'nomankhanaptech@gmail.com');       // Where Contact Us + Order emails should land
// ---------------------------------------------------------------

/**
 * Send an email using Gmail SMTP via PHPMailer.
 *
 * @param string $subject       Email subject
 * @param string $bodyHtml      HTML email body
 * @param string $replyToEmail  Optional reply-to address (e.g. the customer's email)
 * @param string $replyToName   Optional reply-to name
 * @return bool  true on success, false on failure
 */
function sendMail($subject, $bodyHtml, $replyToEmail = '', $replyToName = '') {
    $mail = new PHPMailer(true);
    try {
        // ---- Server settings ----
        $mail->isSMTP();
        $mail->Host       = MAIL_SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = MAIL_SMTP_USERNAME;
        $mail->Password   = MAIL_SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = MAIL_SMTP_PORT;
        $mail->SMTPKeepAlive = false;
        $mail->Timeout = 30;

        // Windows/antivirus SSL-inspection workaround — prevents the
        // "SSL: connection forcibly closed" error some Windows/XAMPP
        // setups hit intermittently when talking to Gmail's SMTP server.
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer'       => false,
                'verify_peer_name'  => false,
                'allow_self_signed' => true,
            ],
        ];

        // ---- Recipients ----
        $mail->setFrom(MAIL_FROM_ADDRESS, MAIL_FROM_NAME);
        $mail->addAddress(MAIL_TO_ADDRESS);
        if ($replyToEmail) {
            $mail->addReplyTo($replyToEmail, $replyToName ?: $replyToEmail);
        }

        // ---- Content ----
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $bodyHtml;
        $mail->AltBody = strip_tags($bodyHtml);

        $mail->send();
        return true;
    } catch (Exception $e) {
        // Log the error instead of breaking the page — the message/order
        // is still saved in the database even if the email fails to send.
        error_log('StepStyle Mail Error: ' . $mail->ErrorInfo);
        return false;
    }
}
