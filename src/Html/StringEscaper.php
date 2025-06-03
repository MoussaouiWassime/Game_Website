<?php

namespace Html;

trait StringEscaper
{
    public function escapeString(?string $text): string
    {
        if ($text === null) {
            $res = "";
        } else {
            $res = htmlspecialchars($text, ENT_QUOTES | ENT_HTML5);
        }
        return $res;
    }

    public function stripTagsAndTrim(?string $text): string
    {
        if ($text === null) {
            $res = "";
        } else {
            $res = strip_tags($text);
            $res = trim($res);
        }
        return $res;

    }
}
