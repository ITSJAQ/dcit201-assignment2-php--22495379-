John Afotey Quaye
22495379
https://github.com/ITSJAQ/dcit201-assignment2-php--22495379-.git

##Project structure 
-'q1-encapsulation/' - 'StudentRecord' and 'index.php'
-'q2-inheritance/'- Product', 'FoodItem', 'ElectronicItem', 'SmartPhone', and 'index.php'
-'q3-polymorphism/' -'Network', 'PaymentMethod', payment implementations, 'checkout()', and 'index.php'
-'q4-abstraction/' - 'Exportable', 'Timestampable', 'ReportExporter','CsvExporter', 'MarkdownExporter', 'saveReport()', 'index.php' and 'output/'

##How to run each question
powershell

php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php

##Copies of Outputs
-q1-encapsulation
Student: Ama Mensah (ID: 10987654)
Initial average: 0

add DCIT 201: OK
add DCIT 203: OK
add MATH 223: OK
Add score> 100 (DCIT 205, 105): REJECTED
Add duplicate (DCIT 201, 90): REJECTED
Add bad format(dcit201, 80): REJECTED

Courses recorded: 3
Average: 69.97
DCIT 201 score & grade: 84.5 -> A
DCIT 203 score & grade: 76 -> B
MATH 223 score & grade: 49.4 -> E
Missing course grade (STAT 201): N/A

Empty name test: InvalidArgumentException - Student name cannot be empty.
$scores access test: Error - Cannot access private property
StudnetRecord:: $scores
$studentId mutation test: Error- Cannot modify readonly property
StudentRecord::$studentId

##q2-Inheritance
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 28.50 | Expires: 2026-11-15
Wireless Mouse (EL-010) -GHS 145.00 | Warranty: 12 months
Pixel 9a (PH-101) -GHS 4,800.00 | Warrantly: 24 months | Storage: 256 GB

Rice expired on 2026-12-28? No
Milk expired on 2026-12-28? Yes

After 10% discount: 
Pixel 9a (PH-101) - GHS 4,320.00 } Warranty: 24 months | Storage: 256 GB

phone instanceof SmartPhone: true
phone instanceof ElectronicItem: true
phone instanceof Product: true
get_parent_class(SmartPhone): ElectronicItem
get_parent_class(ElectronicItem): Product

Q3-Polymorphism
Mobile Money (MTN - 0241234568) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Card ending in 6543 | Amount : GHS 200.00 | Fee: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50
Total of all fees: GHS 10.50 
Invalid mobile money test: Mobile money test: Mobile money phone number must be 10 digits starting with 0.

Q4- Abstraction 
===CSV EXPORT===
Student, Course ,Score
"Ama Mensah", DCIT 201", 84.5
"Prince Boateng", "DCIT 201", 76
"Akosua Owusu", "DCIT 201", 76
#Total records: 3 | Generated on 2026-12-29

===MARKDOWN EXPORT ===
#lab 1 Scores 
| Student | Course | Score |
| --- | --- | --- |
| Ama Mensah |DCIT 201| 84.5|
|Prince Boateng| DCIT 201| 76 |
|Akosua Owusu | DCIT 201 | 91| 

*Total records: 3 | Generated on 2026-12-29*

saved: output/lab1-scores.csv
saved: output/lab1-scores.md

Instantiation test: Error - Cannot instantiate abstract class ReportExporter

#Answers to README questions
#qQuestion 1: Encapsulation ('StudentRecord')
-** privet' vs. 'readonly':**'private' restricts visibility so only methods inside 'StudentRecord' can read or write the property (and methods can still change  its value over time).
-**Why 'StudentId' is 'public readonly' while '$scores' is 'private':** Callers need to read 'studentId', and 'readonly' guarantees it stays immutable after creation. '$scores' must stay 'private' so every insertion and lookup goes through validation rules (course code format, '0'-'100' bounds, no duplicates); making it 'public' would bypass validation, and making it 'readonly' would stop you from adding courses after construction.

## Question 2: Inheritance (Campus shop product)

-**Why 'SmartPhone can use '$this->name' but not '$this->sku':** '$name' is 'protected', so it is visible inside 'Product' and its subclasses ('ElectronicItem', 'SmartPhone', 'FoodItem'). '$sku' is 'private', so it is locked to 'Product'; subclasses must read it through 'getSku()'.
-**Overriding 'final public function getSku()' in 'FoodItem':** Attempting to override it produces a fatal compile-time error:
'''text
Fatal error: Cannot override fianl method Product:: getSku()'

# Question 3: Polymorphism: Checkout Payment Methods

### How 'checkout()' varies without changing its code
'checkout(PaymentMethod $method, float $amount)' depends only on the 'PaymentMethod' contract ('getName()' and 'getFee()'). At runtime, PHP dispatches those calls to the concrete class's implementation via dynamic method dispatch-so 'MobileMoney', 'CardPayment', 'CashPayment', and 'BankTransfer' each compute their own name and fee without 'if', 'switch', or 'instanceof' checks inside 'checkout()'.
###Adding a new payment type (e.g., 'GiftVoucher')

-**What you add:** A new 'GiftVoucher implements PaymentMethod' class containing its own voucher validation, 'getName()', and 'getFee(float $amount)' Logic (plus registering an instance where you build your payment array in 'index.php' or the caller).
-**What you do not change:** 'PaymentMethod' and 'checkout()' remain untouched, keeping the checkout pipeline closed for modification and open for extension.

##Question 4: Abstraction Report Exporters (Template  Method)

###Why 'export()' is 'final' while 'formatHeader()' and 'formatRow()' are 'abstract '

**'export()' is 'final'** because it defines the fixed export pipeline (header-> rows -> footer). Locking it prevents subclasses from skipping validation, altering the order of sections, or breaking consistency across formats.
-**'formatHeader()' and 'formatRow())' are 'abstract'** because every format has a different syntax (comma-separated fields vs. Markdown headings/ tables ), so subclasses are forced to supply those steps.
##Roles of the interface, abstract class, and trait
_**Interface ('Exportable')**: Defines the public contract a('export()', 'getFileExtension()') so callers like 'saveReport()' can accept any exporter regardless of inheritance.
--**Abstract class ('ReportExporter')**: Holds shared state ('$title', '$date'), implements the shared 'final export()' workflow and default 'formatFooter()', and declares the abstract hooks subclasses must implement.
-**Trait ('Timestampable')**: supplies reusable formatting helper behavior ('stamp()') that can be mixed  into classes without occupying single-inheritance slots.

the AI tool Gemini was used to explain coding concepts and errors which were faced in the project.


