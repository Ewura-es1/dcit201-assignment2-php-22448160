<?php

namespace ReportExporters;

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
