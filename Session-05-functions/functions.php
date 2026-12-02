<?php

function readJsonFile($file)
{
    $path = __DIR__ . "/data/" . $file;

    if (!file_exists($path)) {
        return [];
    }

    return json_decode(file_get_contents($path), true);
}