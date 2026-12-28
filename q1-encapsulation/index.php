<?php

declare(strict_types=1);

// Name: Nicholas
// Student ID: 22489222
// Question 1: Encapsulation - Test Program

require_once 'StudentRecord.php';

try {
    $student = new StudentRecord("22489222", "Nicholas");

    echo "STUDENT ACADEMIC RECORD\n";
    echo "=======================\n";

    echo "Student Name: " . $student->getName() . "\n";
    echo "Student ID: " . $student->studentId . "\n\n";

    
    echo "Adding course scores:\n";

    var_dump($student->addScore("DCIT 201", 85));
    var_dump($student->addScore("DCIT 203", 76));
    var_dump($student->addScore("STAT 112", 68));

    
    echo "\nTesting score above 100:\n";
    var_dump($student->addScore("ECON 101", 120));

    
    echo "\nTesting duplicate course:\n";
    var_dump($student->addScore("DCIT 201", 90));

    
    echo "\nTesting invalid course code:\n";
    var_dump($student->addScore("DCIT201", 80));

    
    echo "\nCOURSE SCORES:\n";
    print_r($student->getScores());

    
    echo "\nTotal Courses: " . $student->getCourseCount();
    echo "\nAverage Score: " . $student->getAverage();

    
    echo "\n\nGRADES:\n";

    echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
    echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";
    echo "STAT 112: " . $student->getGrade("STAT 112") . "\n";
    echo "ECON 101: " . $student->getGrade("ECON 101") . "\n";

    
    $student->setName(" Nicholas Mensah ");
    echo "\nUpdated Name: " . $student->getName() . "\n";

    
    echo "\nTesting empty name:\n";

    try {
        $student->setName("   ");
    } catch (InvalidArgumentException $e) {
        echo "Rejected: " . $e->getMessage() . "\n";
    }

    
    echo "\nTesting invalid student ID:\n";

    try {
        $invalidStudent = new StudentRecord("12345", "John");
    } catch (InvalidArgumentException $e) {
        echo "Rejected: " . $e->getMessage() . "\n";
    }

} catch (Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
}