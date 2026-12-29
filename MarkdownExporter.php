/**John Afotey Quaye
 22495379
 Question Number 4*/
<?php

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';
class MarkdownExporter extends ReportExporter
{
        public function getFileExtension(): string
        {
            return 'md';
            }
        protected function formatHeader(array $columns): string
        {
        $heading = "# {$this->title}\n\n";
        $headerRow = ' | ' . implode(' | ', $columns) . ' |';
        $separator = ' | '. implode(' | ', array_fill(0, count($columns), '---')) . ' |' ;

            return $heading . $headerRow. "\n" . $separator;
            }
        protected function formatRow(array $row): string
        {
            $cells = array_map(static fn($v): string => (string) $v, array_values($row));
                return '| ' . implode(' | ', $cells) . ' |';
                }
            protected function formatFooter(int $count): string
            {
                return "\n*". parent::formatFooter($count). '*';
                }
            }