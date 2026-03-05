<?php

declare(strict_types=1);

namespace App\Core;

final class Translator
{
    /** @var array<string, array<string, string>> */
    private static $messagesCache = [];

    public static function normalizeLang(string $raw): string
    {
        $lower = strtolower(trim($raw));
        if ($lower === '') {
            return 'ru';
        }

        if (strpos($lower, ',') !== false) {
            $lower = explode(',', $lower)[0];
        }

        if (strpos($lower, '-') !== false) {
            $lower = explode('-', $lower)[0];
        }

        $candidate = preg_replace('/[^a-z]/', '', $lower);
        if ($candidate === null || $candidate === '') {
            return 'ru';
        }

        return is_file(self::langFilePath($candidate)) ? $candidate : 'ru';
    }

    public static function message(string $key, string $lang): string
    {
        $lang = self::normalizeLang($lang);
        $messages = self::messagesFor($lang);

        if (isset($messages[$key])) {
            return $messages[$key];
        }

        $fallback = self::messagesFor('ru');
        if (isset($fallback[$key])) {
            return $fallback[$key];
        }

        return 'Invalid request.';
    }

    /** @return array<string, string> */
    private static function messagesFor(string $lang): array
    {
        if (isset(self::$messagesCache[$lang])) {
            return self::$messagesCache[$lang];
        }

        $filePath = self::langFilePath($lang);
        if (!is_file($filePath)) {
            self::$messagesCache[$lang] = [];
            return self::$messagesCache[$lang];
        }

        $json = file_get_contents($filePath);
        if ($json === false || trim($json) === '') {
            self::$messagesCache[$lang] = [];
            return self::$messagesCache[$lang];
        }

        $decoded = json_decode($json, true);
        if (!is_array($decoded)) {
            self::$messagesCache[$lang] = [];
            return self::$messagesCache[$lang];
        }

        $result = [];
        foreach ($decoded as $key => $value) {
            if (!is_string($key) || !is_string($value)) {
                continue;
            }

            $result[$key] = $value;
        }

        self::$messagesCache[$lang] = $result;
        return self::$messagesCache[$lang];
    }

    private static function langFilePath(string $lang): string
    {
        return dirname(__DIR__, 2) . '/lang/' . $lang . '.json';
    }
}