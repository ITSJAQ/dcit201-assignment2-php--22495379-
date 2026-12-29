/**John Afotey Quaye
 22495379
 Question Number 4*/
<?php

declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student' => 'Ama Mensah ', 'Course '=> ' DCIT201 ', ' Score ' => 84.5],
    ['Student' => 'Emmanuel Boateng ', 'Course '=> ' DCIT201 ', ' Score ' => 76.0],
    ['Student' => 'Akosua Owusu ', 'Course '=> ' DCIT201 ', ' Score ' => 91.0],
];

$csv = new CsvExporter('Lab 1 Scores', '2026-12-29');
$md = new MarkdownExporter('Lab 1 Scores', '2026-12-29');

echo "=== CSV EXPORT ===\n";
echo $csv->export($rows). "\n\n";

echo "=== MARKDOWN EXPORT ===\n";
echo $md->export($rows) . "\n\n";

$csvPath = saveReport($csv, $rows, 'lab1-scores');
$mdPath = saveReport($md, $rows, 'lab1-scores');
echo "Saved: {$csvPath}\n";
echo "Saved: {$mdPath}\n\n";

//Verify ReportExporter cannot be instantiated
try{
/** @phpstan-ignore-next-line
 */
 new ReportExporter('Invalid', '2026-12-29');
 }catch (Error $e){
    echo 'Instantiation test: '. $e::class . ' - ' . $e->getMessage() . "\n";
     }