<?php
function cookie_set($key, $value, $dias = 30)
{
    setcookie($key, $value, time() + ($dias * 86400), '/');
}

function cookie_get($key, $default = '')
{
    return $_COOKIE[$key] ?? $default;
}
