<?php
$success = "";
$error = "";
$email = $subject = $message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['send'])) {
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    $cleanEmail = str_replace(["\r", "\n"], '', $email);
    $cleanSubject = str_replace(["\r", "\n"], '', $subject);

    if (!filter_var($cleanEmail, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid recipient email address.";
    } elseif ($cleanSubject === '') {
        $error = "Subject is required.";
    } elseif ($message === '') {
        $error = "Message is required.";
    } else {
        $headers = "From: notifications@example.com\r\n"
                 . "Reply-To: notifications@example.com\r\n"
                 . "Content-Type: text/plain; charset=UTF-8";

        if (mail($cleanEmail, $cleanSubject, $message, $headers)) {
            $success = "Notification email sent successfully.";
            $email = $subject = $message = "";
        } else {
            $error = "Failed to send email notification.";
        }
    }
}
?>

<form method="post">
    <input type="email" name="email" placeholder="Recipient Email" value="<?= htmlspecialchars($email) ?>" required>
    <input type="text" name="subject" placeholder="Subject" value="<?= htmlspecialchars($subject) ?>" required>
    <textarea name="message" placeholder="Message" required><?= htmlspecialchars($message) ?></textarea>
    <input type="submit" name="send" value="Send Notification">
</form>

<?php
if ($success !== '') {
    echo "<p>" . htmlspecialchars($success) . "</p>";
}
if ($error !== '') {
    echo "<p>" . htmlspecialchars($error) . "</p>";
}
?>