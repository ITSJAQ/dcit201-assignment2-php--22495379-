/**John Afotey Quaye
 22495379
 Question Number 3*/
 <?php

declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
    }