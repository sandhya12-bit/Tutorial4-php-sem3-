<?php
//Part-1
// Create a User-Defined Function
function greetUser($name) {
    return "Hello, $name! Welcome to PHP.";
}

// Calling the function
echo greetUser("Sandhya");




// Function with Multiple Arguments
function calculateArea($length, $width) {
    return $length * $width;
}
// Calling the function with values
echo "Area = " . calculateArea(5, 10);



//Variable Scope
$globalVar = "I am global";
function testScopeCorrect() {
    // Make global variable accessible inside function
    global $globalVar;
    echo $globalVar;
}
// Calling the function
testScopeCorrect();




//Part-2
// Common String Functions
$text = "Full Stack Development with PHP";
// String length
echo "Length: " . strlen($text) . "<br>";
// Count words
echo "Word Count: " . str_word_count($text) . "<br>";
// Reverse string
echo "Reversed: " . strrev($text) . "<br>";
// Find position of "PHP"
echo "Position of PHP: " . strpos($text, "PHP") . "<br>";
// Replace "PHP" with "JavaScript"
echo "Replace: " . str_replace("PHP", "JavaScript", $text);




// Explode & Implode
$fruits = "apple,banana,grape,orange";
// Convert string to array
$fruitArray = explode(",", $fruits);
// Print each fruit
foreach ($fruitArray as $fruit) {
    echo $fruit . "<br>";
}
// Join array with |
$joined = implode(" | ", $fruitArray);
echo "Joined: $joined";



// String Security
$input = "<script>alert('hack');</script> Welcome";
// Convert special characters to safe HTML
$safe = htmlspecialchars($input);
echo "Safe output: $safe<br><br>";
// Trim example
$dirty = "  Hii my name is sandhya khatri  ";
echo "Before trim: '$dirty'<br>";
echo "After trim: '" . trim($dirty) . "'";



//Part-3 File Handling

//Create and Write to a File
// Open file in write mode
$file = fopen("note.txt", "w");
// Write text to file
fwrite($file, "This is line 1.\n");
fwrite($file, "This is line 2.\n");
// Close file
fclose($file);
echo "File written successfully.";




//Read from a File

// Open file in read mode
$file = fopen("note.txt", "r");
// Read all content
$content = fread($file, filesize("note.txt"));
// Display content
echo nl2br($content);
// Close file
fclose($file);



// Read Line by Line
// Open file
$file = fopen("note.txt", "r");
// Read until end of file
while (!feof($file)) {
    echo fgets($file) . "<br>";
}
// Close file
fclose($file);



//Append to a File
// Open file in append mode
$file = fopen("note.txt", "a");
// Add new line
fwrite($file, "Appended via PHP tutorial.\n");
// Close file
fclose($file);
// Read the file directly
echo nl2br(file_get_contents("note.txt"));




//Error Handling with die()
// Try to load missing file
require "config.php" or die("Required file not found. Contact admin.");

// This will not run if file is missing
echo "Config loaded.";



//try...catch
// Function that throws error on divide by zero
function divideNumbers($a, $b) {
    if ($b == 0) {
        throw new Exception("Cannot divide by zero!");
    }
    return $a / $b;
}

try {
    // This will cause exception
    echo divideNumbers(10, 0);
} catch (Exception $e) {
    // Custom error message
    echo "Error: " . $e->getMessage();
}





?>


