<?php

namespace App\Helpers;

class Helper
{
    /**
     * Format a string, removing spaces and replacing them with hyphens
     *
     * @param string $string
     * @return string
     */
    public static function formatString(string $string) : string
    {
        return strtolower(str_replace(' ', '-', $string));
    }
}
