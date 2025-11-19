<?php
// Linear Search Program in PHP

// This program creates an array, asks the user
// for a value to search, and performs a manual
// Linear Search (no built-in search functions).

// Linear Search function
// This function loops through the array one element at a time.
// If the target value matches an element, it returns the index.
// If the loop finishes with no match, it returns -1.
function linearSearch($array, $target) {
    for ($i = 0; $i < count($array); $i++) {
        if ($array[$i] == $target) {   // Compare target with each element
            return $i;                 // Return index if match found
        }
    }
    return -1; // Return -1 if not found
}

// Create an array with at least 10 elements
$data = [10, 25, 37, 42, 58, 63, 79, 81, 95, 100];

// Ask user for input
echo "Enter value to search: ";
$target = trim(fgets(STDIN));   // Read input from keyboard

// Perform linear search
$result = linearSearch($data, $target);

// Output the result
if ($result != -1) {
    echo "$target found at index $result.\n";
} else {
    echo "$target not found.\n";
}
?>
