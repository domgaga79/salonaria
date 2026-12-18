<?php
require __DIR__ . '/app/init.php';
if (current_user()) {
    redirect('public/dashboard.php');
}
redirect('public/login.php');
