<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $courses = $_POST["courses"];
    echo "<h3>Selected Courses</h3>";
    echo "<ul>";
    foreach ($courses as $course) {
        echo "<li>$course</li>";
    }
    echo "</ul>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Multiple Selection</title>
</head>
<body>
    <h2>Select Your Courses</h2>
    <form method="POST" action="">
        <label>Choose Courses:</label><br>
        <select name="courses[]" multiple size="5">
            <option value="PHP">PHP</option>
            <option value="Java">Java</option>
            <option value="Python">Python</option>
            <option value="HTML">HTML</option>
            <option value="CSS">CSS</option>
            <option value="JavaScript">JavaScript</option>
        </select>
        <br><br>
        <button type="submit">Submit</button>
    </form>
    <p>Hold Ctrl to select multiple options</p>
</body>
</html>