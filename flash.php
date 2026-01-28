<?php
function set_flash($msg) {
    $_SESSION['flash'] = $msg;
}

function show_flash() {
    if (isset($_SESSION['flash'])) {
        echo "<p class='flash'>" . htmlspecialchars($_SESSION['flash']) . "</p>";
        unset($_SESSION['flash']);
    }
}
?>
