/**John Afotey Quaye
 22495379
 Question Number 1*/
 <?php

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('10987654', 'Ama Mensah ');
echo "Student: {$record->getName()}(ID: {$record->studentId})\n";
echo "Initial average: ". $record->getAverage() . "\n\n";

//Valid scores

$results = [
'DCIT 201'=>$record->addScore('DCIT 201', 84.5),
'DCIT 203' =>$record-> addScore('DCIT 203', 76.0),
 'MATH 223' => $record-> addScore('MATH 223', 49.4),
 ];
 foreach ($results as $course => $added){
    echo "Add {$course}: ". ($added? 'OK' : 'REJECTED') . "\n";
    }
//Rejected cases: score > 100, duplicate course, bad format
echo 'Add score > 100 (DCIT 205, 105): '
    .($record->addScore('DCIT 205', 105.0)? 'OK' : 'REJECTED') . "\n";
echo 'Add duplicate (DCIT 201, 90):'
    . ($record->addScore('DCIT 201', 90.0)? 'OK' : 'REJECTED') . "\n";
echo 'Add bad format(dcit 201, 80): '
    . ($record->addScore('dcit201', 80.0)? 'OK' : 'REJECTED'). "\n";

echo "\nCourses recorded: ". $record->getCourseCount() . "\n";
echo 'Average: ' . $record->getAverage() . "\n";
echo 'DCIT 201 score & grade: '. $record->getScore('DCIT 201'). '->'. $record->getGrade('DCIT 201'). "\n";
echo 'DCIT 203 score & grade: '. $record->getScore('DCIT 203'). '->'. $record->getGrade('DCIT 203'). "\n";
echo 'MATH 223 score & grade: '. $record->getScore('MATH 223'). '->'. $record->getGrade('MATH 223'). "\n";
echo 'Missing course grade (STAT 201): '. $record->getGrade('STAT 201')."\n\n";

//1. Empty name rejected (InvalidArgumentException)
try{
    $record->setName('  ');
    }catch (Throwable $e){
        echo 'Empty name test: '. $e::class . ' - '. $e->getMessage() . "\n";
     }

 //2. $scores cannot be accessed from outside (Error)

 try{
  /** @phpstan-ignore-next-line */
    $scores = $record->scores;
    }catch(Throwable $e){
        echo '$scores access test: ' . $e::class . ' - '. $e->getMessage() . "\n";
}
//3. $studentId cannot be changed (Error)
try{
    /* @phpstan-ignore-next-line */
    $record->studentId = '99999999';
    } catch (Throwable $e){
        echo '$studentId mutation test: ' .$e::class . ' - ' . $e->getMessage() . "\n";}