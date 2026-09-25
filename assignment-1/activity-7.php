<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignment 1 Activity 7</title>
</head>

<body>
    <?php
    $numberOne = 42;
    $numberTwo = 56;
    $remainderOne = $numberOne;
    $remainderTwo = $numberTwo;

    while ($remainderTwo != 0) {
        $leftover = $remainderOne % $remainderTwo;
        $remainderOne = $remainderTwo;
        $remainderTwo = $leftover;
    }

    echo "The HCF of $numberOne and $numberTwo is: $remainderOne";
    ?>
</body>

</html>