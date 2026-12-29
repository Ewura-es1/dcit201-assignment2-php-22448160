<?php

namespace ReportExporters;

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $output = "# " . $this->title . "\n\n";

        $output .= "| " . implode(" | ", $columns) . " |\n";

        $output .= "|";

        foreach ($columns as $column) {
            $output .= " --- |";
        }

        $output .= "\n";

        return $output;
    }

    protected function formatRow(array $row): string
    {
        $output = "| ";

        $output .= implode(" | ", $row);

        $output .= " |\n";

        return $output;
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}
?>
