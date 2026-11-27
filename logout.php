<?php
session_start();
?>

<script>
if (confirm("Apakah Anda yakin mau logout?")) {
    window.top.location.replace("login.php");
} else {
    window.history.back();
}
</script>