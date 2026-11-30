<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5a Q1</title>
</head>
<body>
    <?php
        $name = "Afiq Asyraaf Bin Wan Ali";
        $matricNumber = "AI240065";
        $course = "3 BIW";
        $yearOfStudy = "3";
        $address = "Pura Kencana";
    ?>

    <table border="1">
        <tr>
            <th>Detail</th>
            <th>Information</th>
        </tr>
        <tr>
            <td>Name</td>
            <td><?php echo htmlspecialchars($name); ?></td>
        </tr>
        <tr>
            <td>Matric number</td>
            <td><?php echo htmlspecialchars($matricNumber); ?></td>
        </tr>
        <tr>
            <td>Course</td>
            <td><?php echo htmlspecialchars($course); ?></td>
        </tr>
        <tr>
            <td>Year of study</td>
            <td><?php echo htmlspecialchars($yearOfStudy); ?></td>
        </tr>
        <tr>
            <td>Address</td>
            <td><?php echo htmlspecialchars($address); ?></td>
        </tr>
    </table>
</body>
</html>
