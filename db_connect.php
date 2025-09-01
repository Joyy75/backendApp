<?php 

$conn = mysqli_connect("localhost", "joyy", "joyy7520#", "wad_shop");

if (!$conn) {
    die(mysqli_connect_errno());
}