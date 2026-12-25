<?php
try {
    $conn = new PDO ("mysql:host=localhost;dbname=shopmanager", "root","");
    $conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    // echo "success";
} catch (PDOException $th) {
    echo "failure" . $th->getMessage();
}