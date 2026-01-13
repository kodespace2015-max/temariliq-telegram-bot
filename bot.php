<?php

require __DIR__ . '/vendor/autoload.php';

use Longman\TelegramBot\Telegram;
use Longman\TelegramBot\Request;
use Longman\TelegramBot\TelegramLog;

$bot_api_key  = getenv('BOT_API_KEY') ?: '8309953274:AAFSjKQvtEKIHUL4DyUOZm9MVYTkpNz7XSY';
$bot_username = getenv('BOT_USERNAME') ?: '@TemariLiQExamBot';  // ← CHANGE THIS!

try {
    $telegram = new Telegram($bot_api_key, $bot_username);
    $telegram->handle();  // Handles incoming webhook updates
} catch (Exception $e) {
    TelegramLog::error($e->getMessage());
    http_response_code(500);
    echo "Server error";
}
