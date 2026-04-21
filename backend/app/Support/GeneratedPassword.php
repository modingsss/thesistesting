<?php

namespace App\Support;

class GeneratedPassword
{
    public static function make(int $length = 10): string
    {
        $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lowercase = 'abcdefghijklmnopqrstuvwxyz';
        $numbers = '0123456789';
        $characters = $uppercase . $lowercase . $numbers;

        $password = '';
        $password .= $uppercase[random_int(0, strlen($uppercase) - 1)];
        $password .= $numbers[random_int(0, strlen($numbers) - 1)];

        for ($index = 0; $index < $length - 2; $index++) {
            $password .= $characters[random_int(0, strlen($characters) - 1)];
        }

        $passwordArray = str_split($password);
        shuffle($passwordArray);

        return implode('', $passwordArray);
    }
}
