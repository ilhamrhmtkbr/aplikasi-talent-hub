<?php

namespace ilhamrhmtkbr\App\Helper;

class RepositoryHelper
{
    public static function getTimeAgo(string $time): string
    {
        $diffInSeconds = strtotime('now') - strtotime($time);

        if ($diffInSeconds < 60) {
            $timeAgo = $diffInSeconds . ' seconds ago';
        } elseif ($diffInSeconds < 3600) {
            $timeAgo = floor($diffInSeconds / 60) . ' minutes ago';
        } elseif ($diffInSeconds < 86400) {
            $timeAgo = floor($diffInSeconds / 3600) . ' hours ago';
        } else {
            $timeAgo = floor($diffInSeconds / 86400) . ' days ago';
        }

        return $timeAgo;
    }
}
