<?php
// Set cookie
setcookie("username", "Ritika", time() + 3600); // expires in 1 hour
?>

<!DOCTYPE html>
<html>
<body>

<?php
// Check cookie
if(isset($_COOKIE["username"])) {
    echo "Cookie Value: " . $_COOKIE["username"];
} else {
    echo "Cookie is not set yet.";
}
?>

</body>
</html>
