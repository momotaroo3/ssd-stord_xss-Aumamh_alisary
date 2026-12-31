<?php
// XAMPP الافتراضي: المستخدم root بدون كلمة مرور. غيّرها إن كنت قد عيّنت كلمة مرور مختلفة في MySQL الخاص بـ XAMPP
$conn = new mysqli("localhost", "root", "", "xss_lab");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}