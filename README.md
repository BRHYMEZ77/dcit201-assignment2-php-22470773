# dcit201-assignment2-php-22470773
Name: Gerrard Nii Odartey Mills-Lamptey
ID: 22470773
Repository: https://github.com/BRHYMEZ77/dcit201-assignment2-php-22470773

Question 1- Encapsulation 

How to Run:
 type 'cd q1-encapsulation' in a powershell terminal.
 then type 'php -S localhost:8080' in the same terminal.
 then type 'http://localhost:8080' in a browser or ctrl + left click to follow the link.



Output:

Student Record
Student ID: 10912345

Name: Ama Mensah

Valid scores
Add DCIT 201: 84	Accepted	PASS
Add DCIT 203: 76.5	Accepted	PASS
Add MATH 223: 63	Accepted	PASS
Add STAT 221: 48	Accepted	PASS
Invalid scores
Score above 100 (DCIT 205, 105)	Rejected	PASS
Duplicate course (DCIT 201, 90)	Rejected	PASS
Badly formatted code (dcit201, 70)	Rejected	PASS
Summary
Courses recorded	4	PASS
Average	67.88	PASS
Grades
DCIT 201	A	PASS
DCIT 203	B+	PASS
MATH 223	C	PASS
STAT 221	E	PASS
UGRC 110	N/A	PASS
Protection
Set empty name	Name cannot be empty.	PASS
Read $scores from outside	Cannot access private property StudentRecord::$scores from global scope	PASS
Change $studentId	Cannot modify readonly property StudentRecord::$studentId	PASS

ReadMe Questions:

Private controls who can access a property whereas Readonly controls how often a property can be written.

$studentId is public and readonly because the ID needs to identify the records and the other codes need to read it without it ever changing therefore the public allows it to read directly and the readonly blocks any later changes.

Question 2 - Inheritance

How to Run:
type 'cd q2-inheritance' in a powershell terminal.
then type 'php index.php' in a powershell terminal.

Output:

 Product summaries 
Jasmine Rice 5kg (FD-001) - GHS 120.00, Expires: 2027-08-31
Fresh Milk 1L (FD-002) - GHS 18.50, Expires: 2026-11-15
USB-C Charger (EL-001) - GHS 85.00, Warranty: 6 months
Galaxy A15 (SP-001) - GHS 1800.00, Warranty: 12 months, Storage: 128GB

 Expiry check (today: 2026-12-29) 
FD-001: Not expired
FD-002: Expired

 10% discount on the phone 
Galaxy A15 (SP-001) - GHS 1620.00, Warranty: 12 months, Storage: 128GB

 Is a SmartPhone a Product? 
SmartPhone instanceof SmartPhone:     bool(true)
SmartPhone instanceof ElectronicItem: bool(true)
SmartPhone instanceof Product:        bool(true)
Parent of SmartPhone:     ElectronicItem
Parent of ElectronicItem: Product

Readme Questions:
SmartPhone uses $this->name instead of $this->sku because $name is protected and only visible within Product and SmartPhone inherits from Product through ElectronicItem so it can access $this->name, on the other hand $sku is private so only the codes written in Product can access it therefore since SmartPhone is not in Product it cannot access it.

Adding getSku() in FoodItem:
So adding:
 public function getSku(): string
{
    return "FOOD";
}
To FoodItem

Gave me this error message:
Fatal error: Cannot override final method Product::getSku() in C:\Users\gerra\dcit201-assignment2-php-22470773\q2-inheritance\FoodItem.php on line 26

The reason for the error message is that getSku() is declared final in Product, which means no subclass may redefine it. PHP checks this when it loads the FoodItem class, so the script stops before any output is printed. This guarantees that every product reports its SKU in the same way. Upon taking it of FoodItem the program continues to run as normal.


Question 3 - Polymorphism

How To Run:

type 'cd q3-polymorphism' in a powershell terminal.
then type 'php index.php' in a powershell terminal.

Outputs:
First output;
Amount: GHS 200.00     Method: Card ending 1234     Fee: GHS 5.00      Total: GHS 205.00
Amount: GHS 200.00     Method: Cash Payment     Fee: GHS 0.00      Total: GHS 200.00
Amount: GHS 200.00     Method: Bank Transfer     Fee: GHS 3.50      Total: GHS 203.50
Total fees: GHS 10.50

Second output;
Amount: GHS 200.00     Method: Cash Payment     Fee: GHS 0.00      Total: GHS 200.00
Amount: GHS 200.00     Method: Bank Transfer     Fee: GHS 3.50      Total: GHS 203.50
Total fees: GHS 10.50
Rejected: Invalid phone number '12345': it must be 10 digits starting with 0.

ReadMe QUestions:

checkout() accepts any object that implements the PaymentMethod interface. The interface guarantees that the object has getName() and getFee(), so the function can call them without knowing the class and each class writes its own version of those to methods.

What to change and not change when adding a new payment type like a gift voucher:

What to change;
-A new class, for example GiftVoucher implements PaymentMethod, with its own getName() and getFee().
-A require_once for that class and a new GiftVoucher object where it is used (here, index.php).

What not to change;
checkout(), the PaymentMethod interface and the Network enum.


Question 4 - Abstraction

How to Run:
type 'cd q4-polymorphism' in a powershell terminal.
then type 'php index.php' in a powershell terminal.

Outputs:
First Output;
--- CsvExporter ---
Name,Lab 1,Lab 2,Total
Ama Mensah,18,17,35
Kofi Boateng,15,19,34
Esi Owusu,20,16,36
Number of records: 3. Generated on 2026-12-29
Saved to: output/lab_scores.csv

--- MarkdownExporter ---
# Lab Scores

| Name | Lab 1 | Lab 2 | Total |
| --- | --- | --- | --- |
| Ama Mensah | 18 | 17 | 35 |
| Kofi Boateng | 15 | 19 | 34 |
| Esi Owusu | 20 | 16 | 36 |

Number of records: 3. Generated on 2026-12-29
Saved to: output/lab_scores.md

--- Instantiating the abstract class ---

Output from using Try/Catch:
In line Error message;
Cannot instantiate abstract class ReportExporter.intelephense(P1098)
Cannot instantiate abstract class 'ReportExporter'PHP(PHP2401)

Output containing error message;
--- CsvExporter ---
Name,Lab 1,Lab 2,Total
Ama Mensah,18,17,35
Kofi Boateng,15,19,34
Esi Owusu,20,16,36
Number of records: 3. Generated on 2026-12-29
Saved to: output/lab_scores.csv

--- MarkdownExporter ---
# Lab Scores

| Name | Lab 1 | Lab 2 | Total |
| --- | --- | --- | --- |
| Ama Mensah | 18 | 17 | 35 |
| Kofi Boateng | 15 | 19 | 34 |
| Esi Owusu | 20 | 16 | 36 |

Number of records: 3. Generated on 2026-12-29
Saved to: output/lab_scores.md

--- Instantiating the abstract class ---
Caught: Cannot instantiate abstract class ReportExporter


ReadMe Questions:
export() is final because it locks in the fixed report sequence so that child classes cannot reorder or skip steps whereas formatHeader and formatRow are abstract because their formatting varies by output type, forcing each subclass to implement its own version.

Exportable- It serves as an interface and it holds no method bodies.It indicates what a function or class can do.
ReportExporter - Serves as the abstract class and holds codes and abstract methods.It cannot be instantiated.
Timestampable- It is the trait and it holds code. It enables reusability of codes.

Use Of AI:
I used AI to aid me and guide me throughout the coding processes, help me correct mistakes, clean up the codes and breakdown the concepts and reasons behind certains methods and help me to understand the errors I encountered. I also used it to help me provide good explanations to the ReadMe questions.