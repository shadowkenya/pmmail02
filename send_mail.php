<?php
require __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fullnames = $_POST['fullname'] ?? [];
    $emails = $_POST['email'] ?? [];
    $schools = $_POST['school'] ?? [];
    $intakes = $_POST['intake'] ?? [];
    $admission_numbers = $_POST['admission_number'] ?? [];
    $apply_links = $_POST['apply_link'] ?? [];
    $amounts = $_POST['amount'] ?? []; // ✅ New field

    $results = [];

    foreach ($emails as $index => $email) {
        $fullname = trim($fullnames[$index] ?? '');
        $school = trim($schools[$index] ?? '');
        $intake = trim($intakes[$index] ?? '');
        $admission_number = trim($admission_numbers[$index] ?? '');
        $apply_link = trim($apply_links[$index] ?? '#');
        $amount = trim($amounts[$index] ?? '$0'); // ✅ Default value

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $results[$email] = 'Invalid email';
            continue;
        }

        // ✅ Beautifully formatted email body
        $body = "
            <div style='font-family: Arial, sans-serif; color: #333;'>
                <h3 style='color: #0078ff;'>Dear $fullname,</h3>
                <p>Congratulations! You have been awarded a scholarship.</p>

                <table border='0' cellpadding='10' cellspacing='0' width='100%' 
                style='border-collapse: collapse; max-width: 500px; background: #f9f9f9; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1);'>
                    <tr style='background-color: #0078ff; color: #fff; text-align: left;'>
                        <th style='padding: 12px 15px; font-size: 16px;' colspan='2'>Scholarship Information</th>
                    </tr>
                    <tr>
                        <td style='padding: 10px 15px; font-weight: bold;'>Full Name:</td>
                        <td style='padding: 10px 15px;'>$fullname</td>
                    </tr>
                    <tr style='background-color: #f1f7ff;'>
                        <td style='padding: 10px 15px; font-weight: bold;'>University:</td>
                        <td style='padding: 10px 15px;'>$school</td>
                    </tr>
                    <tr>
                        <td style='padding: 10px 15px; font-weight: bold;'>Intake:</td>
                        <td style='padding: 10px 15px;'>$intake</td>
                    </tr>
                    <tr style='background-color: #f1f7ff;'>
                        <td style='padding: 10px 15px; font-weight: bold;'>Admission Number:</td>
                        <td style='padding: 10px 15px;'>$admission_number</td>
                    </tr>
                    <tr>
                        <td style='padding: 10px 15px; font-weight: bold;'>Amount:</td>
                        <td style='padding: 10px 15px;'>$amount</td>
                    </tr>
                </table>

                <p style='margin-top: 20px;'>You can complete your application and enrollment by clicking the link below:</p>
                <p>
                    <a href='$apply_link' target='_blank' 
                    style='background: #0078ff; color: #fff; text-decoration: none; padding: 10px 20px; border-radius: 6px; display: inline-block; font-weight: 500;'>
                    Apply / Enroll Now
                    </a>
                </p>

                <p style='margin-top: 25px;'>Best regards,<br><strong>Peter Mayende</strong></p>
            </div>
        ";

        $mail = new PHPMailer(true);
        try {
            // SMTP setup
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'shadowkenya254@gmail.com';
            $mail->Password = 'kkqzjihxpddrcunp'; // Gmail App Password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';

            // Sender and recipient
            $mail->setFrom('shadowkenya254@gmail.com', 'Shadow Team');
            $mail->addAddress($email, $fullname);

            // Email content
            $mail->isHTML(true);
            $mail->Subject = 'Congratulations! Scholarship Awarded';
            $mail->Body = $body;

            // Send
            $mail->send();
            $results[$email] = '✅ Success';
        } catch (Exception $e) {
            $results[$email] = "❌ Mailer Error: {$mail->ErrorInfo}";
        }
    }

    // Output results to the browser
    echo "<h3>Results:</h3><ul>";
    foreach ($results as $email => $status) {
        echo "<li><strong>$email:</strong> $status</li>";
    }
    echo "</ul>";

} else {
    http_response_code(405);
    echo "Method Not Allowed";
}
?>
