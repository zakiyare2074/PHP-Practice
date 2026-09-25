<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignment 1 Activity 2</title>
</head>

<body>
    <?php
    $value = 45;

    echo "Number: $value<br>";
    if ($value % 3 == 0 && $value % 5 == 0) {
        echo "The number can be divided by 3 and 5.";
    } elseif ($value % 3 == 0) {
        echo "The number can be divided by 3.";
    } elseif ($value % 5 == 0) {
        echo "The number can be divided by 5.";
    } else {
        echo "The number cannot be divided by 3 or 5.";
    }
    ?>
</body>

</html>