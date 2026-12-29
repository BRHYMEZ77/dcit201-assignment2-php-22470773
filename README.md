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
