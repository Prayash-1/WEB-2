<?php
$success = "";
$error = "";

if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if (empty($name) || empty($email) || empty($phone) || empty($subject) || empty($message)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address.";
    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $error = "Phone number must contain 10 digits.";
    } else {
        $to = "yourname@example.com";
        $email_message = "Name: $name\nEmail: $email\nPhone: $phone\nSubject: $subject\nMessage: $message\n";
        $headers = "From: webmaster@example.com\r\nReply-To: $email\r\n";

        if (mail($to, $subject, $email_message, $headers)) {
            $success = "Your message has been sent successfully.";
        } else {
            $error = "Sorry, message could not be sent.";
        }
    }
}
?>

<form method="post">
    <input type="text" name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="phone" placeholder="Phone" required>
    <input type="text" name="subject" placeholder="Subject" required>
    <textarea name="message" placeholder="Message" required></textarea>
    <input type="submit" name="submit" value="Send Message">
</form>

<?php echo $success . $error; ?>