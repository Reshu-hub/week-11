<!DOCTYPE html>
<html>
<head>
    <title>Remove Duplicates</title>
</head>
<body>
    <h2>Remove Duplicate Elements</h2>

    <?php
    $arr = array(10, 20, 10, 30, 20, 40);

    echo "Original Array: ";
    print_r($arr);

    $result = array_unique($arr);

    echo "<br><br>After Removing Duplicates: ";
    print_r($result);
    ?>

</body>
</html>