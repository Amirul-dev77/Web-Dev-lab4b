<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5a Q3</title>
</head>
<body>
    <?php 
        // 1. Define the function to calculate area
        function calculateArea($width, $height) {
            $area = $width * $height;
            return $area;
        }

        // 2. Choose the values (matching your screenshot sample)
        $width = 4;
        $height = 2;

        // 3. Call the function
        $result = calculateArea($width, $height);
    ?>

    <p>
        <strong>The area of a rectangle with a width of <?php echo $width; ?> and <?php echo $height; ?> is <?php echo $result; ?></strong>
    </p>
    
</body>
</html>