<!DOCTYPE html>
<html>
<head>
    <title>Vowel Counter</title>
</head>
<body>
    <h2>Vowels and Consonants Counter</h2>

    <?php
    $str = "Hello World";
    $vowels = 0;
    $consonants = 0;

    $str = strtolower($str);

    for ($i = 0; $i < strlen($str); $i++) {
        $ch = $str[$i];

        if ($ch >= 'a' && $ch <= 'z') {
            if (strpos("aeiou", $ch) !== false) {
                $vowels++;
            } else {
                $consonants++;
            }
        }
    }

    echo "String: Hello World <br>";
    echo "Vowels: $vowels <br>";
    echo "Consonants: $consonants";
    ?>

</body>
</html>