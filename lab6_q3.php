<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 6 Q3 - Rectangle Area</title>
</head>
<body>
    <h2>Rectangle Area Calculation</h2>

    <?php
    // Function to calculate the area of a rectangle
    function calculateArea($length, $width) {
        return $length * $width;
    }

    // Call the function with example values
    $length = 5;  // Example length
    $width = 8;   // Example width

    $area = calculateArea($length, $width);

    // Display the result
    echo "The area of a rectangle with length $length and width $width is: $area";
    ?>
</body>
</html>
