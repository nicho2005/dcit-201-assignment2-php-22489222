DCIT 201 – Assignment 2

Object-Oriented Programming Principles in PHP

Student Information

* Name: Nicholas
* Student ID: 22489222
* Course: DCIT 201 – Programming I
* Department: Computer Science
* University: University of Ghana
* Academic Year: 2026/2027
* Assignment: Assignment 2

GitHub Repository

Repository Name: dcit201-assignment2-php-22489222

Repository Link: [https://github.com/nicho2005/dcit201-assignment2-php-22489222]

⸻

1. Project Description

This assignment demonstrates the four main principles of Object-Oriented Programming (OOP) using PHP.

The four principles covered are:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each question is stored in its own folder and includes a PHP test program.

2. Project Structure

dcit201-assignment2-php-22489222/
│
├── q1-encapsulation/
│   ├── StudentRecord.php
│   └── index.php
│
├── q2-inheritance/
│   ├── Product.php
│   ├── FoodItem.php
│   ├── ElectronicItem.php
│   ├── SmartPhone.php
│   └── index.php
│
├── q3-polymorphism/
│   └── index.php
│
├── q4-abstraction/
│   ├── index.php
│   └── output/
│       ├── student_scores.csv
│       └── student_scores.md
│
└── README.md

3. Requirements

* PHP 8.4 or later.
* Visual Studio Code or another code editor.
* PHP must be installed and accessible from the command line.

4. How to Run Each Question

Open the project folder in VS Code and use the terminal.

Question 1 – Encapsulation

php q1-encapsulation/index.php

This program creates a student academic record, validates student information, stores course scores, calculates averages and assigns grades.

Question 2 – Inheritance

php q2-inheritance/index.php

This program demonstrates inheritance using Product, FoodItem, ElectronicItem and SmartPhone classes.

Question 3 – Polymorphism

php q3-polymorphism/index.php

This program demonstrates different payment methods using a common PaymentMethod interface.

Question 4 – Abstraction

php q4-abstraction/index.php

This program exports student records into CSV and Markdown formats and saves the files in the output folder.

⸻

5. Program Outputs

The following are representative outputs from the test programs. Minor formatting and file-path differences may occur.

Question 1 – Encapsulation

STUDENT ACADEMIC RECORD
=======================
Student Name: Nicholas
Student ID: 22489222
Adding course scores:
bool(true)
bool(true)
bool(true)
Testing score above 100:
bool(false)
Testing duplicate course:
bool(false)
Testing invalid course code:
bool(false)
Total Courses: 3
Average Score: 76.33
GRADES:
DCIT 201: A
DCIT 203: B+
STAT 112: C+
ECON 101: N/A
Updated Name: Nicholas Mensah
Testing empty name:
Rejected: Student name cannot be empty.
Testing invalid student ID:
Rejected: Student ID must be exactly 8 digits.

Question 2 – Inheritance

CAMPUS SHOP PRODUCTS
====================
Product: Bread, SKU: FD-001, Price: GHS 20.00, Expiry Date: 2026-12-20
Product: Jasmine Rice 5kg, SKU: FD-002, Price: GHS 120.00, Expiry Date: 2027-12-20
Product: Laptop, SKU: EL-001, Price: GHS 4,500.00, Warranty: 24 months
Product: Samsung Galaxy, SKU: SP-001, Price: GHS 3,500.00, Warranty: 12 months, Storage: 256GB
FOOD EXPIRY CHECK
bool(true)
bool(false)
SMARTPHONE DISCOUNT
New Price: GHS 3,150.00
INHERITANCE CHECK
bool(true)
ElectronicItem
SMARTPHONE SKU: SP-001

Question 3 – Polymorphism

CAMPUS SHOP CHECKOUT
====================
Payment Method: Mobile Money (MTN)
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00
Payment Method: Card ending in 3456
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00
Payment Method: Cash
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00
Payment Method: Bank Transfer (GCB Bank)
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50
TOTAL PAYMENT FEES: GHS 11.00
INVALID MOBILE MONEY TEST
Rejected: Phone number must be 10 digits and start with 0.

Question 4 – Abstraction

STUDENT REPORT EXPORTERS
========================
CSV REPORT
----------
"Student","Course","Score"
"Nicholas","DCIT 201","85"
"Ama","DCIT 203","78"
"Kofi","STAT 112","92"
MARKDOWN REPORT
---------------
# Student Scores
| Student | Course | Score |
| --- | --- | --- |
| Nicholas | DCIT 201 | 85 |
| Ama | DCIT 203 | 78 |
| Kofi | STAT 112 | 92 |
Records: 3
Generated on [current date].
FILES SAVED SUCCESSFULLY
TESTING ABSTRACT CLASS
Rejected: Cannot instantiate an abstract class.

⸻

6. Answers to the README Questions

Question 1 – Encapsulation

Difference between private and readonly

Private is an access modifier that prevents a property from being accessed directly outside its class. Readonly prevents a property from being reassigned after initialization.

Why is $studentId public and readonly while $scores is private?

The student ID is public so that it can be viewed outside the class, but readonly prevents it from being changed. The scores are private because they should only be modified through methods such as addScore(), which validates the information before storing it.

Question 2 – Inheritance

Why can SmartPhone access $this->name but not $this->sku?

The name property is protected, meaning the parent class and its child classes can access it. The SKU property is private, meaning it can only be accessed directly inside the Product class.

SmartPhone can still retrieve the SKU through the public getSku() method.

What happens when getSku() is overridden in FoodItem?

The Product class declares getSku() as final. When FoodItem tries to override it, PHP produces an error similar to:

Fatal error: Cannot override final method Product::getSku()

This happens because a final method cannot be overridden by a child class.

Question 3 – Polymorphism

How does checkout() produce different results without changing its code?

The checkout() function accepts any object that implements the PaymentMethod interface. Each payment class provides its own implementation of getName() and getFee().

Therefore, the same checkout() function produces different results depending on the payment object passed to it. This is polymorphism.

How can a gift voucher payment method be added?

A GiftVoucher class can be created that implements the PaymentMethod interface. It would provide its own getName() and getFee() methods.

The existing checkout() function would not need to change because the new class would follow the same interface.

Question 4 – Abstraction

Why is export() final while formatHeader() and formatRow() are abstract?

The export() method is final because the main export process should remain the same for every exporter. It controls how the header, rows and footer are combined.

The formatHeader() and formatRow() methods are abstract because different exporters need different formatting rules. CSV uses comma-separated values while Markdown uses headings and tables.

Compare the interface, abstract class and trait.

* Interface: Defines the methods that a class must implement. In this assignment, Exportable defines export() and getFileExtension().
* Abstract class: Provides shared properties and methods while requiring child classes to implement certain methods. ReportExporter provides the common export process.
* Trait: Allows methods to be reused by different classes. Timestampable provides the stamp() method for generating timestamps.

⸻

7. AI Tool Usage Declaration

AI assistance was used during this assignment to help understand the PHP programming concepts, generate and review code, identify possible errors and explain the different OOP principles.

ChatGPT was used as an AI tool during the development of the four questions. The generated code was incorporated into the assignment with guidance and explanations to support my understanding of how the programs work.

⸻

8. Conclusion

This assignment helped me understand how the four main Object-Oriented Programming principles can be implemented using PHP.

I gained practical experience working with classes, objects, constructors, access modifiers, inheritance, interfaces, abstract classes, traits and methods.

The assignment also improved my understanding of PHP programming and the use of GitHub for version control.