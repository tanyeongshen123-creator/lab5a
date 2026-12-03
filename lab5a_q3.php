<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5a Q3</title>
</head>
<body>
    <?php
        function calculateArea($width, $height) {
            return $width * $height;
        }

        $width = 30;
        $height = 12;
        $area = calculateArea($width, $height);
    ?>

    <p><strong>The area of a rectangle with a width of <?php echo $width; ?> and <?php echo $height; ?>
     is <?php echo $area; ?></strong></p>
</body>
</html>