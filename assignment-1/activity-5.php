<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignment 1 Activity 5</title>
</head>

<body>
    <?php
    $original = 90731;
    $workingNumber = $original;
    $backward = 0;

    while ($workingNumber > 0) {
        $lastDigit = $workingNumber % 10;
        $backward = $backward * 10 + $lastDigit;
        $workingNumber = (int)($workingNumber / 10);
    }

    echo "The reverse of $original is: $backward";
    ?>
</body>

</html>