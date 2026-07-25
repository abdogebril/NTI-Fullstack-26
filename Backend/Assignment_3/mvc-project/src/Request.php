<?php

namespace Abdullah\Mvc;

class Request
{
    /**
     * Returns the raw query string sent by the front controller (index.php).
     * Example: "Report/customerById"
     */
    public function QueryString(): string
    {
        return $_SERVER['QUERY_STRING'] ?? '';
    }
}
