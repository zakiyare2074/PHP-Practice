<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignment 1 Activity 1</title>
</head>

<body>
    <?php
    $firstValue = 27;
    $secondValue = 14;
    $thirdValue = 36;
    $greatest = $firstValue;
    $smallest = $firstValue;

    if ($secondValue > $greatest) {
        $greatest = $secondValue;
    }
    if ($thirdValue > $greatest) {
        $greatest = $thirdValue;
    }
    if ($secondValue < $smallest) {
        $smallest = $secondValue;
    }
    if ($thirdValue < $smallest) {
        $smallest = $thirdValue;
    }

    echo "Values: $firstValue, $secondValue, $thirdValue<br>";
    echo "Greatest value: $greatest<br>";
    echo "Smallest value: $smallest";
    ?>
</body>

</html>