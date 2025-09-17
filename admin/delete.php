<?php
include 'db.php';
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $conn->query("DELETE FROM contact_form WHERE id = $id");
}
header("Location: contact.php");
exit();
?>
