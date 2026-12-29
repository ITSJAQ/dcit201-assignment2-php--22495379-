/**John Afotey Quaye
 22495379
 Question Number 4*/
 <?php

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
        }
    protected function formatHeader(array $columns): string
    {
        return $this->encodeCsvRow($columns);
        }
    protected function formatRow(array $row): string
    {
        return $this->encodeCsvRow(array_values($row));
        }
    protected function formatFooter(int $count): string
    {
        return '#'. parent:: formatFooter($count);
        }
    /**
     *@param array<int, mixed> $fields
         */
         private function encodeCsvRow(array $fields): string
         {
            $handle = fopen('php://temp', 'r+');
            if($handle ===false){
                throw new RuntimeException('Unable to open temporary stream for CSV formatting. ');
                }
            fputcsv($handle, array_map(static fn($v): string => (string) $v, $fields));
            rewind($handle);
            $line = stream_get_contents($handle);
            fclose($handle);

            return rtrim($line === false ? '' : $line, "\r\n");
            }
        }