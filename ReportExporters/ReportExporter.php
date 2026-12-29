<?php

namespace ReportExporters;

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date)
    {
        $this->title = $title;
        $this->date = $date;
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    public function formatFooter(int $count): string
    {
        return "Total records: " . $count . "\n" . $this->stamp($this->date);
    }
     final public function export(array $rows): string
     {
         $columns = array_keys($rows[0] ?? []);

         $output = $this->formatHeader($columns);

         foreach ($rows as $row) {
             $output .= $this->formatRow($row);
         }

         $output .= $this->formatFooter(count($rows));

         return $output;
     }

}
?>