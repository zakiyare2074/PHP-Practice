<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignment 1 Activity 6</title>
</head>

<body>
    <?php
    $leftNumber = 9;
    $rightNumber = 15;
    $leftPart = $leftNumber;
    $rightPart = $rightNumber;

    while ($rightPart != 0) {
        $leftover = $leftPart % $rightPart;
        $leftPart = $rightPart;
        $rightPart = $leftover;
    }

    $leastCommonMultiple = ($leftNumber * $rightNumber) / $leftPart;
    echo "The LCM of $leftNumber and $rightNumber is: $leastCommonMultiple";
    ?>
</body>

</html>