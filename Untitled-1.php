<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = strip_tags(trim($_POST["name"]));
    $email   = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $message = strip_tags(trim($_POST["message"]));

    if (empty($name) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        exit("Заполните все поля корректно.");
    }

    $mail = new PHPMailer(true);

    try {
        // SMTP настройки (пример для Gmail)
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'your_email@gmail.com';       // ваш логин
        $mail->Password   = 'app_password';               // пароль приложения
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        // От кого и кому
        $mail->setFrom('your_email@gmail.com', 'Сайт');
        $mail->addAddress('asulgin2011@gmail.com', 'Создатель'); // кому
        $mail->addReplyTo($email, $name);                      // ответить отправителю

        // Содержимое
        $mail->isHTML(true);
        $mail->Subject = 'Сообщение с сайта';
        $mail->Body    = "
            <h3>Новое сообщение</h3>
            <p><b>Имя:</b> " . htmlspecialchars($name) . "</p>
            <p><b>Email:</b> " . htmlspecialchars($email) . "</p>
            <p><b>Сообщение:</b><br>" . nl2br(htmlspecialchars($message)) . "</p>
        ";

        $mail->send();
        echo "Спасибо! Сообщение отправлено.";
    } catch (Exception $e) {
        http_response_code(500);
        echo "Ошибка отправки: {$mail->ErrorInfo}";
    }
}
?>