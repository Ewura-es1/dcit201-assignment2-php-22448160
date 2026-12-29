<?php

namespace ReportExporters;

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = __DIR__ . "/output";

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $extension = $e->getFileExtension();

    $filePath = $folder . "/" . $basename . "." . $extension;

    file_put_contents($filePath, $e->export($rows));

    return $filePath;
}
?>