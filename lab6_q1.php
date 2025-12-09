<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 6 Q1 - My Details</title>
    <style>
        table {
            border-collapse: collapse;
            width: 50%;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid black;
            padding: 8px;
        }
        th {
            text-align: left;
        }
    </style>
</head>
<body>
    <?php
    // Student details
    $name = "Lee Mun Qi";
    $matric = "AI230162";
    $course = "Software Engineering";
    $year = "3";
    $address = "Jinjang Utara, 52000 Kuala Lumpur";
    ?>

    <h2>My Details</h2>
    <table>
        <tr>
            <th>Name</th>
            <td><?php echo $name; ?></td>
        </tr>
        <tr>
            <th>Matric Number</th>
            <td><?php echo $matric; ?></td>
        </tr>
        <tr>
            <th>Course</th>
            <td><?php echo $course; ?></td>
        </tr>
        <tr>
            <th>Year of Study</th>
            <td><?php echo $year; ?></td>
        </tr>
        <tr>
            <th>Address</th>
            <td><?php echo $address; ?></td>
        </tr>
    </table>
</body>
</html>
