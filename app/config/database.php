<?php

$conn = new mysqli('localhost', 'root', '1234', 'cinema');

if ($conn->connect_error) {
    die("Error de conexion: " . $conn->connect_error);
}