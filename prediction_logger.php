<?php
function log_prediction($type, $input, $output)
{
    $dir = __DIR__ . '/data';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $file = $dir . '/predictions.csv';
    $isNew = !file_exists($file);
    $handle = fopen($file, 'a');
    if ($handle === false) {
        return false;
    }

    if ($isNew) {
        fputcsv($handle, ['timestamp', 'type', 'input', 'output'], ',', '"', '\\');
    }

    $row = [
        date('Y-m-d H:i:s'),
        $type,
        json_encode($input, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        trim(str_replace(["\r", "\n"], [' ', ' '], (string)$output)),
    ];

    fputcsv($handle, $row, ',', '"', '\\');
    fclose($handle);
    return true;
}
