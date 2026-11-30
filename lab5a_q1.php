<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5a Q1</title>
    <style>
        table {
            border-collapse: collapse;
            width: 50%;
        }
        td {
            border: 1px solid #333;
            padding: 8px;
        }
    </style>
</head>
<body>
    <?php
        $name = "Tan Yeong Shen";
        $matricNumber = "AI240186";
        $course = "Bachelor of Computer Science (Web Technology) with Honours";
        $yearOfStudy = "Year 2";
        $address = "Parit Raja, 86400 Batu Pahat, Johor";
    ?>

    <table>
        <tr>
            <td><strong>Name</strong></td>
            <td><?php echo htmlspecialchars($name); ?></td>
        </tr>
        <tr>
            <td><strong>Matric Number</strong></td>
            <td><?php echo htmlspecialchars($matricNumber); ?></td>
        </tr>
        <tr>
            <td><strong>Course</strong></td>
            <td><?php echo htmlspecialchars($course); ?></td>
        </tr>
        <tr>
            <td><strong>Year of Study</strong></td>
            <td><?php echo htmlspecialchars($yearOfStudy); ?></td>
        </tr>
        <tr>
            <td><strong>Address</strong></td>
            <td><?php echo htmlspecialchars($address); ?></td>
        </tr>
    </table>
</body>
</html>