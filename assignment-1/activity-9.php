<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignment 1 Activity 9</title>
</head>

<body>
    <?php
    $testNumber = 37;
    $prime = true;

    if ($testNumber < 2) {
        $prime = false;
    }

    for ($possibleFactor = 2; $possibleFactor * $possibleFactor <= $testNumber; $possibleFactor++) {
        if ($testNumber % $possibleFactor == 0) {
            $prime = false;
            break;
        }
    }

    if ($prime) {
        echo "$testNumber is a prime number.";
    } else {
        echo "$testNumber is not a prime number.";
    }
    ?>
</body>

</html>