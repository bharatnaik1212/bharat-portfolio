<?php
/**
 * contact-mail.php
 * ------------------------------------------------------------
 * Backend handler for the Contact Form (contact.php).
 *
 * STATUS: Ready for PHPMailer integration.
 * PHPMailer itself is NOT installed/implemented here on purpose.
 * Install it via Composer:
 *
 *      composer require phpmailer/phpmailer
 *
 * Then uncomment the "PHPMailer SENDING BLOCK" section below and
 * fill in your SMTP credentials.
 * ------------------------------------------------------------
 */

require_once __DIR__ . '/config.php';

header('Content-Type: application/json');

$response = [
    'status'  => 'error',
    'message' => 'Something went wrong. Please try again later.'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ---------------------------------------------------------
    // 1. COLLECT & SANITIZE INPUT
    // ---------------------------------------------------------
    $fullName = trim(filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_SPECIAL_CHARS));
    $email    = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_SPECIAL_CHARS));
    $phone    = trim(filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_SPECIAL_CHARS));
    $subject  = trim(filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_SPECIAL_CHARS));
    $message  = trim(filter_input(INPUT_POST, 'message', FILTER_SANITIZE_SPECIAL_CHARS));

    // ---------------------------------------------------------
    // 2. VALIDATION
    // ---------------------------------------------------------
    $errors = [];

    if (empty($fullName) || strlen($fullName) < 3) {
        $errors[] = 'Please enter a valid full name.';
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (empty($phone) || strlen($phone) < 7) {
        $errors[] = 'Please enter a valid phone number.';
    }

    if (empty($subject)) {
        $errors[] = 'Please enter a subject.';
    }

    if (empty($message) || strlen($message) < 10) {
        $errors[] = 'Message should be at least 10 characters long.';
    }

    if (!empty($errors)) {
        $response['status']  = 'error';
        $response['message'] = implode(' ', $errors);
        echo json_encode($response);
        exit;
    }

    // ---------------------------------------------------------
    // 3. PHPMAILER SENDING BLOCK (Currently disabled)
    // ---------------------------------------------------------
    /*
    // Import PHPMailer here
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;

    require __DIR__ . '/../vendor/autoload.php';

    $mail = new PHPMailer(true);

    try {
        // Configure SMTP here
        $mail->isSMTP();
        $mail->Host       = 'smtp.yourdomain.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'your-email@yourdomain.com';
        $mail->Password   = 'your-email-password';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom($email, $fullName);
        $mail->addAddress(SITE_EMAIL, SITE_NAME);
        $mail->addReplyTo($email, $fullName);

        $mail->isHTML(true);
        $mail->Subject = 'New Contact Form Submission: ' . $subject;
        $mail->Body    = "
            <h3>New message from Hope Foundation website</h3>
            <p><strong>Name:</strong> {$fullName}</p>
            <p><strong>Email:</strong> {$email}</p>
            <p><strong>Phone:</strong> {$phone}</p>
            <p><strong>Subject:</strong> {$subject}</p>
            <p><strong>Message:</strong><br>{$message}</p>
        ";

        // Send Email
        $mail->send();

        $response['status']  = 'success';
        $response['message'] = 'Thank you! Your message has been sent successfully.';
    } catch (Exception $e) {
        $response['status']  = 'error';
        $response['message'] = "Message could not be sent. Error: {$mail->ErrorInfo}";
    }
    */

    // ---------------------------------------------------------
    // 4. TEMPORARY SUCCESS RESPONSE (until PHPMailer is installed)
    // ---------------------------------------------------------
    $response['status']  = 'success';
    $response['message'] = 'Thank you, ' . $fullName . '! Your message has been received. Our team will contact you shortly. (Note: Email sending will be activated once PHPMailer is installed.)';

    echo json_encode($response);
    exit;
}

echo json_encode($response);
