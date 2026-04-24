<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $mobile = $_POST["mobile"];
    $website = $_POST["website"];
    $gender = $_POST["gender"];
    $agree = isset($_POST["agree"]) ? "Yes" : "No";

    $errors = [];

    if (empty($name)) {
        $errors[] = "Name is required";
    } elseif (!preg_match("/^[a-zA-Z ]*$/", $name)) {
        $errors[] = "Name should contain only letters";
    }

    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }

    if (empty($mobile)) {
        $errors[] = "Mobile is required";
    } elseif (!preg_match("/^[0-9]{10}$/", $mobile)) {
        $errors[] = "Mobile should be 10 digits";
    }

    if (!empty($website) && !filter_var($website, FILTER_VALIDATE_URL)) {
        $errors[] = "Invalid website URL";
    }

    if (empty($gender)) {
        $errors[] = "Gender is required";
    }

    if ($agree == "No") {
        $errors[] = "You must agree to terms";
    }

    if (empty($errors)) {
        echo "<h3>Registration Successful!</h3>";
        echo "<p>Name: $name</p>";
        echo "<p>Email: $email</p>";
        echo "<p>Mobile: $mobile</p>";
        echo "<p>Website: $website</p>";
        echo "<p>Gender: $gender</p>";
    } else {
        foreach ($errors as $error) {
            echo "<p style='color:red'>$error</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Form</title>
</head>
<body>
    <h2>Registration Form</h2>
    <form method="POST" action="">
        <label>Name:</label>
        <input type="text" name="name"><br><br>

        <label>Email:</label>
        <input type="email" name="email"><br><br>

        <label>Mobile:</label>
        <input type="text" name="mobile"><br><br>

        <label>Website:</label>
        <input type="text" name="website"><br><br>

        <label>Gender:</label>
        <input type="radio" name="gender" value="Male">Male
        <input type="radio" name="gender" value="Female">Female<br><br>

        <input type="checkbox" name="agree" value="1">I agree<br><br>

        <button type="submit">Submit</button>
    </form>
</body>
</html>