<?php
declare(strict_types=1);

interface NotificationInterface
{
    public const MAX_LENGTH = 250;

    public function send(string $recipient, string $message): bool;
    public function getChannelName(): string;
    // Дополнение к заданию: нужно, чтобы сервис мог вывести причину ошибки
    public function getLastError(): string;
}

class EmailNotification implements NotificationInterface
{
    private string $error = '';

    public function send(string $recipient, string $message): bool
    {
        $this->error = '';
        if (!str_contains($recipient, '@')) {
            $this->error = 'получатель не содержит «@»';
            return false;
        }
        if (mb_strlen($message) > self::MAX_LENGTH) {
            $this->error = 'сообщение длиннее ' . self::MAX_LENGTH . ' символов';
            return false;
        }
        return true;
    }

    public function getChannelName(): string { return 'Email'; }
    public function getLastError(): string { return $this->error; }
}

class SmsNotification implements NotificationInterface
{
    private const SMS_LIMIT = 70;
    private string $error = '';

    public function send(string $recipient, string $message): bool
    {
        $this->error = '';
        if (!str_starts_with($recipient, '+')) {
            $this->error = 'номер должен начинаться с «+»';
            return false;
        }
        if (mb_strlen($message) > self::SMS_LIMIT) {
            $this->error = 'сообщение длиннее ' . self::SMS_LIMIT . ' символов';
            return false;
        }
        return true;
    }

    public function getChannelName(): string { return 'SMS'; }
    public function getLastError(): string { return $this->error; }
}

class PushNotification implements NotificationInterface
{
    public function send(string $recipient, string $message): bool
    {
        // Всегда успешно, но текст обрезается до MAX_LENGTH
        $message = mb_substr($message, 0, self::MAX_LENGTH);
        echo "   (push отправлен, длина текста: " . mb_strlen($message) . ")" . PHP_EOL;
        return true;
    }

    public function getChannelName(): string { return 'Push'; }
    public function getLastError(): string { return ''; }
}

class NotificationService
{
    /** @param NotificationInterface[] $channels */
    public function sendAll(array $channels, string $recipient, string $message): void
    {
        foreach ($channels as $channel) {
            $ok = $channel->send($recipient, $message);
            echo $channel->getChannelName() . ': '
                . ($ok ? 'успешно' : 'ошибка (' . $channel->getLastError() . ')') . PHP_EOL;
        }
    }
}

$channels = [new EmailNotification(), new SmsNotification(), new PushNotification()];
$service = new NotificationService();

echo "=== Короткое сообщение ===" . PHP_EOL;
$service->sendAll($channels, '+79001234567', 'Ваш код: 1234');

echo PHP_EOL . "=== Слишком длинное сообщение ===" . PHP_EOL;
$service->sendAll($channels, 'user@mail.com', str_repeat('Длинный текст. ', 25));

echo PHP_EOL . "=== Неверный получатель ===" . PHP_EOL;
$service->sendAll($channels, 'ivan', 'Привет!');
