<?php
setcookie("username", "Prayash", time() + 3600, "/");
echo "Cookie created successfully.";
?>


<?php
if (isset($_COOKIE["username"])) {
    echo "Welcome " . $_COOKIE["username"];
} else {
    echo "Cookie is not available.";
}
?>