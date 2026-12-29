/**John Afotey Quaye
 22495379
 Question Number 2*/
 <?php

declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
        public function __construct(
            string $name,
            float $price,
            string $sku,
            private string $expiryDate,
            ){
                $parsed = DateTimeImmutable:: createFromFormat('!Y-m-d', $this->expiryDate);
                if($parsed ===false || $parsed->format('Y-m-d')!== $this->expiryDate){
                    throw new InvalidArgumentException('Expiry date must be in Y-m-d format.');
                    }
                parent:: __construct($name, $price, $sku);
        }

    public function isExpired(string $today): bool
    {
        $todayDate = DateTimeImmutable:: createFromFormat('!Y-m-d', $today);
        $expiry = DateTimeImmutable::createFromFormat('!Y-m-d', $this->expiryDate);
        if($todayDate === false || $todayDate->format('Y-m-d') !==$today){
            throw new InvalidArgumentException('Today date must be in Y-m-d format. ');
            }
            return $todayDate > $expiry;
    }
    public function getFoodSummary(): string
    {
        return $this->getSummary(). " | Expires: {$this->expiryDate}";
        }
    }