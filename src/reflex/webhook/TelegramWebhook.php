<?php

declare(strict_types=1);

namespace reflex\webhook;

use pocketmine\scheduler\AsyncTask;
use pocketmine\Server;
use reflex\configuration\Configuration;

final class TelegramWebhook {
    private static ?self $instance = null;

    public static function init() : void {
        $config = Configuration::getSettings();
        self::$instance = new self(
            $config['telegram-bot-token'],
            $config['telegram-chat-id']
        );
    }

    public static function getInstance() : ?self {
        return self::$instance;
    }

    private function __construct(
        private readonly string $botToken,
        private readonly string $chatId
    ) {}

    public function send(string $message, bool $async = true) : void {
        if ($this->botToken === '' || $this->chatId === '') {
            return;
        }

        $async ? $this->sendAsync($message) : $this->sendSync($message);
    }

    private function sendAsync(string $message) : void {
        Server::getInstance()->getAsyncPool()->submitTask(
            new class($this->botToken, $this->chatId, $message) extends AsyncTask {
                public function __construct(
                    private readonly string $botToken,
                    private readonly string $chatId,
                    private readonly string $message
                ) {}

                public function onRun() : void {
                    $this->sendRequest();
                }

                private function sendRequest() : void {
                    $ch = curl_init("https://api.telegram.org/bot{$this->botToken}/sendMessage");
                    curl_setopt_array($ch, [
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_POST => true,
                        CURLOPT_POSTFIELDS => http_build_query([
                            'chat_id' => $this->chatId,
                            'text' => $this->message,
                            'parse_mode' => 'HTML'
                        ])
                    ]);
                    curl_exec($ch);
                    curl_close($ch);
                }
            }
        );
    }

    private function sendSync(string $message) : void {
        $ch = curl_init("https://api.telegram.org/bot{$this->botToken}/sendMessage");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query([
                'chat_id' => $this->chatId,
                'text' => $message,
                'parse_mode' => 'HTML'
            ])
        ]);
        curl_exec($ch);
        curl_close($ch);
    }
}