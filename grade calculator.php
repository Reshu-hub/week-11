<!DOCTYPE html>
<html>
<head>
    <title>Student Grade Calculator</title>
</head>
<body>

    <h2>Student Grade Calculator</h2>

    <?php
    $marks = 85;

    echo "Marks: $marks <br>";

    if ($marks >= 90) {
        echo "Grade: A+";
    } elseif ($marks >= 80) {
        echo "Grade: A";
    } elseif ($marks >= 70) {
        echo "Grade: B";
    } elseif ($marks >= 60) {
        echo "Grade: C";
    } elseif ($marks >= 40) {
        echo "Grade: D";
    } else {
        echo "Fail";
    }
    ?>

</body>
</html>