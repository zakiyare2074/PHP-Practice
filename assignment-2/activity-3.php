<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignment 2 Activity 3</title>
    <style>
        table {
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 0.5rem;
            text-align: left;
        }
    </style>
</head>

<body>
    <?php
    $learners = [
        ["code" => "CA221", "fullName" => "Mohamed Ahmed Ali", "mobile" => "0648440403", "place" => "Laba Dhagax, Wardhiigley"],
        ["code" => "CA223", "fullName" => "Ahmed Abdi Jama", "mobile" => "0647223201", "place" => "Taleex, Hodan"],
        ["code" => "CA221", "fullName" => "Amina Nur Adan", "mobile" => "0646990276", "place" => "Macmacaanka, Dharkeynley"]
    ];
    ?>

    <h1>Learner Information</h1>
    <table>
        <tr>
            <th>Code</th>
            <th>Name</th>
            <th>Mobile</th>
            <th>Place</th>
        </tr>
        <?php
        foreach ($learners as $learner) {
            echo "<tr>";
            echo "<th>" . $learner["code"] . "</th>";
            echo "<td>" . $learner["fullName"] . "</td>";
            echo "<td>" . $learner["mobile"] . "</td>";
            echo "<td>" . $learner["place"] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>

</html>