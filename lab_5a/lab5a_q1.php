<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5a Q1</title>
</head>
<body>
    <?php 
        
        $name = "Amirul bin Amiruddin";
        $matric_number = "AI230100";          
        $course = "Bachelor of Web Technology"; 
        $year_of_study = "Year 3";            
        $address = "Parit Raja, Johor";       
    ?>
 
    <table border="1" cellspacing="0" cellpadding="5">
        <tr>
            <td><strong>Name</strong></td>
            <td><?php echo $name; ?></td> 
        </tr>
        <tr>
            <td><strong>Matric Number</strong></td>
            <td><?php echo $matric_number; ?></td> 
        </tr>
        <tr>
            <td><strong>Course</strong></td>
            <td><?php echo $course; ?></td> 
        </tr>
        <tr>
            <td><strong>Year of Study</strong></td>
            <td><?php echo $year_of_study; ?></td> 
        </tr>
        <tr>
            <td><strong>Address</strong></td>
            <td><?php echo $address; ?></td> 
        </tr>
    </table>
    
</body>
</html>