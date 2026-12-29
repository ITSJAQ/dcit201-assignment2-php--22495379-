/**John Afotey Quaye
 22495379
 Question Number 4*/
<?php

declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
        $outputDir= __DIR__. '/output';
        if(!is_dir($outputDir) && !mkdir($outputDir, 0775, true)&& !is_dir($outputDir){
            throw new RuntimeException("Failed to create output directory: {$outputDir}");
            }

        $safeBasename= basename($basename);
        $extension = ltrim($e->getFileExtension(), '.');
        $path = $outputDir. '/' . $safeBasename. '.' . $extension;

        $content =$e->export($rows);
        if(file_put_contents($path, $content . "\n") === false){
            throw new RuntimeException("Failed to write report to: {$path}");
            }
        return "output/{$safeBasename}.{$extension}";
        }