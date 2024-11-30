<?php

namespace ilhamrhmtkbr\App\Helper;

class SessionHelper
{
    private static string $sessionFile = __DIR__ . '/../' . 'session.txt';

    public static function setSessionData(array $data): void
    {
        file_put_contents(self::$sessionFile, json_encode($data));
    }

    public static function getSessionData(): ?array
    {
        if (file_exists(self::$sessionFile)) {
            $sessionData = json_decode(file_get_contents(self::$sessionFile), true);
            return $sessionData;
        } else {
            return null;
        }
    }

    public static function destroySessionData(): void
    {
        if (file_exists(self::$sessionFile)) {
            unlink(self::$sessionFile);
        }
    }
}
