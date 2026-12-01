<?php

function readJsonFile($file)
{
    $path = __DIR__ . "/data/" . $file;

    $content = file_get_contents($path);

    return json_decode($content, true);
}
