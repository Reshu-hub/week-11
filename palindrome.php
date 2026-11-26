<!DOCTYPE html>
<html>
<head>
    <title>Palindrome Checker</title>
</head>
<body>
    <h2>Palindrome Checker</h2>

    <?php
    $str = "madam";
    $rev = strrev($str);

    echo "Original String: $str <br>";

    if ($str == $rev) {
        echo "It is a Palindrome";
    } else {
        echo "It is not a Palindrome";
    }
    ?>

</body>
</html>