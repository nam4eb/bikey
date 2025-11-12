<?php

namespace App\Support;

class TextNormalizer
{
    public static function ascii(?string $str): string
    {
        if ($str === null) return '';
        $str = mb_strtolower($str, 'UTF-8');
        $map = [
            'a' => 'áàạảãâấầậẩẫăắằặẳẵ',
            'e' => 'éèẹẻẽêếềệểễ',
            'i' => 'íìịỉĩ',
            'o' => 'óòọỏõôốồộổỗơớờợởỡ',
            'u' => 'úùụủũưứừựửữ',
            'y' => 'ýỳỵỷỹ',
            'd' => 'đ',
        ];
        foreach ($map as $ascii => $chars) {
            $str = preg_replace("/[$chars]/u", $ascii, $str);
        }
        // Remove any remaining non-alphanumeric characters (keep spaces for LIKE split)
        $str = preg_replace('/[^a-z0-9\s-]/u', ' ', $str);
        $str = preg_replace('/\s+/', ' ', trim($str));
        return $str;
    }
}

