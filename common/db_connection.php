<?php

$conn = mysqli_connect('localhost', 'root', '', 'epes');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
