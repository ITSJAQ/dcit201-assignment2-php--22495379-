/**John Afotey Quaye
 22495379
 Question Number 1*/
 <?php

declare(strict_types=1);

class StudentRecord
{
    /**
     *Course scores keyed by course
     *
     * -@var array<string, float>
     */
     private array $scores =[];

     public function __construct(
        public readonly string $studentId,
        private string $name,
        ){
        if(preg_match('/^\d{8}$/', $this->studentId) !== 1){
        throw new InvalidArgumentException(
            'Student ID must be exactly 8 digits.'
        );
        }
        $this->setName($this->name);
        }

        public function setName(string $name): void
        {
            $trimmed = trim($name);
            if($trimmed ===''){
                throw new InvalidArgumentException('Student name cannot be empty.');
                }
                $this->name = $trimmed;
        }
        public function getName(): string
        {
        return $this->name;
        }
        public function addScore(string $courseCode, float $score): bool
        {
            if(preg_match('/^[A-Z]{4} \d{3}$/',$courseCode)!== 1){
                return false;
                }
            if ($score<0.0 || $score> 100.0){
                return false;
                }
            if(array_key_exists($courseCode, $this->scores)){
            return false;
            }
            $this->scores[$courseCode]=$score;
            return true;
            }
        public function getScore(string $courseCode): ?float
        {
        return $this->scores[$courseCode] ?? null;
        }
        public function getCourseCount(): int
        {
        return count($this->scores);
        }
    public function getAverage(): float
    {
    $count = $this->getCourseCount();
    if ($count ===0 ){
        return 0.0;
        }
    return round(array_sum($this->scores) / $count, 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!array_key_exists($courseCode, $this->scores)){
            return 'N/A';
        }
    $band = (int) floor($this->scores[$courseCode]);

    return match (true){
        $band >= 80 && $band <= 100 => 'A',
        $band >= 75 && $band <= 79 => 'B+',
        $band >= 70 && $band <= 74 => 'B',
        $band >= 65 && $band <= 69 => 'C+',
        $band >= 60 && $band <= 64 => 'C',
        $band >= 55 && $band <= 59 => 'D+',
        $band >= 50 && $band <= 54 => 'D',
        $band >= 45 && $band <= 49 => 'E',
        $band >= 0 && $band <= 44 => 'F',
        default => 'N/A'};
        }
    }