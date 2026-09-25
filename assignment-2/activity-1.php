<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignment 2 Activity 1</title>
</head>

<body>
    <?php
    $scores = [5, -7, 12, 10, -7, 11, -6, 12, 1, -7, 2, 9];
    $sum = 0;
    $evenSum = 0;
    $oddSum = 0;
    $lowest = $scores[0];
    $highest = $scores[0];
    $lowestPlaces = [];
    $highestPlaces = [];

    foreach ($scores as $position => $score) {
        $sum += $score;

        if ($score % 2 == 0) {
            $evenSum += $score;
        } else {
            $oddSum += $score;
        }

        if ($score < $lowest) {
            $lowest = $score;
        }
        if ($score > $highest) {
            $highest = $score;
        }
    }

    foreach ($scores as $position => $score) {
        if ($score == $lowest) {
            $lowestPlaces[] = $position + 1;
        }
        if ($score == $highest) {
            $highestPlaces[] = $position + 1;
        }
    }

    echo "Scores: ";
    foreach ($scores as $score) {
        echo "$score ";
    }
    echo "<br>Total: $sum<br>";
    echo "Even total: $evenSum<br>";
    echo "Odd total: $oddSum<br>";
    echo "Lowest value: $lowest<br>";
    echo "Lowest positions: ";
    foreach ($lowestPlaces as $place) {
        echo "$place ";
    }
    echo "<br>Highest value: $highest<br>";
    echo "Highest positions: ";
    foreach ($highestPlaces as $place) {
        echo "$place ";
    }
    ?>
</body>

</html>