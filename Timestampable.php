/**John Afotey Quaye
 22495379
 Question Number 4*/
<?php

declare(strict_types=1);

trait Timestampable
{
    protected function stamp(string $date): string
    {
        return "Generated on {$date}";
        }
    }