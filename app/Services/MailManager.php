<?php

namespace App\Services;

class MailManager
{
    public function sendMail(string $email, object $template): void
    {
        \Mail::to($email)->send($template);

    }

}
