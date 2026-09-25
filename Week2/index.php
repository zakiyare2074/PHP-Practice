<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Practice Week 2</title>
</head>

<body>
    <?php
    echo "Week 2 practice<br><br>";

    echo "While loop:<br>";
    $step = 3;
    while ($step <= 18) {
        echo "$step ";
        $step += 3;
    }

    echo "<br><br>Do while loop:<br>";
    $factor = 1;
    $multiplier = 4;
    do {
        $factor = $factor * $multiplier;
        $multiplier--;
    } while ($multiplier > 0);
    echo "Factorial result: $factor<br><br>";

    echo "Nested loop:<br>";
    for ($group = 1; $group <= 2; $group++) {
        for ($member = 1; $member <= 4; $member++) {
            echo "Group $group member $member<br>";
        }
    }

    $names = array("Hodan", "Bilal", "Sahal");
    echo "<br>Numeric array:<br>";
    foreach ($names as $name) {
        echo "$name<br>";
    }

    $profile = array("name" => "Hodan", "city" => "Hargeisa", "level" => "beginner");
    $profile["course"] = "PHP";
    echo "<br>Associative array:<br>";
    foreach ($profile as $label => $detail) {
        echo "$label: $detail<br>";
    }

    $books = array(
        array("title" => "PHP Basics", "pages" => 120),
        array("title" => "Web Design", "pages" => 90)
    );
    echo "<br>Nested array:<br>";
    foreach ($books as $book) {
        echo $book["title"] . " - " . $book["pages"] . " pages<br>";
    }

    echo "Total profile fields: " . count($profile) . "<br>";
    echo "Profile keys:<br>";
    print_r(array_keys($profile));
    ?>
</body>

</html>