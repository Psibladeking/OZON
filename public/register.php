<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/core.php';
if (isset($_SESSION['user_id'])) {
    redirect('/profile.php');
}
require APP_ROOT . '/app/Views/register.php';
