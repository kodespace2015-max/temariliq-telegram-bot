<?php

namespace Longman\TelegramBot\Commands\UserCommands;

use Longman\TelegramBot\Commands\UserCommand;
use Longman\TelegramBot\Request;

class StartCommand extends UserCommand
{
    protected $name = 'start';
    protected $description = 'Start TemariLiQ Bot';
    protected $usage = '/start';
    protected $version = '1.0.0';

    public function execute()
    {
        $message = $this->getMessage();
        $chat_id = $message->getChat()->getId();

        $welcome = "🇪🇹 <b>Welcome to TemariLiQ Exam Bot!</b> 🎉\n\n" .
                   "Tap the button below to access our web app and explore:\n" .
                   "📚 High-quality notes ✍️ Model exams 🤓 Quizzes 🏆 Trivia\n\n" .
                   "First, please share your phone number 👇";

        $keyboard = [
            'keyboard'          => [[['text' => "📱 Share Phone Number", 'request_contact' => true]]],
            'resize_keyboard'   => true,
            'one_time_keyboard' => true
        ];

        $data = [
            'chat_id'      => $chat_id,
            'text'         => $welcome,
            'parse_mode'   => 'HTML',
            'reply_markup' => json_encode($keyboard)
        ];

        return Request::sendMessage($data);
    }
}
