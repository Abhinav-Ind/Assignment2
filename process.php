<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars(trim($_POST["name"] ?? ""));
    $email = htmlspecialchars(trim($_POST["email"] ?? ""));
    $phone = htmlspecialchars(trim($_POST["phone"] ?? ""));
    $dob = htmlspecialchars($_POST["dob"] ?? "");
    $gender = htmlspecialchars($_POST["gender"] ?? "");
    $course = htmlspecialchars($_POST["course"] ?? "");
    $address = htmlspecialchars(trim($_POST["address"] ?? ""));

    if (
        $name == "" || $email == "" || $phone == "" ||
        $dob == "" || $gender == "" || $course == "" ||
        $address == "" || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match("/^[0-9]{10}$/", $phone)
    ) {
        die("Invalid information. Please go back and enter valid details.");
    }

} else {
    die("Please submit the registration form first.");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container result">

        <h1>Registration Successful!</h1>

        <p class="success">
            Your details have been submitted successfully.
        </p>

        <h2>Submitted Information</h2>

        <table>
            <tr>
                <th>Full Name</th>
                <td><?php echo $name; ?></td>
            </tr>

            <tr>
                <th>Email</th>
                <td><?php echo $email; ?></td>
            </tr>

            <tr>
                <th>Phone</th>
                <td><?php echo $phone; ?></td>
            </tr>

            <tr>
                <th>Date of Birth</th>
                <td><?php echo $dob; ?></td>
            </tr>

            <tr>
                <th>Gender</th>
                <td><?php echo $gender; ?></td>
            </tr>

            <tr>
                <th>Course</th>
                <td><?php echo $course; ?></td>
            </tr>

            <tr>
                <th>Address</th>
                <td><?php echo $address; ?></td>
            </tr>
        </table>

        <a href="index.html" class="back-button">
            Register Another Student
        </a>

    </div>

</body>
</html>
