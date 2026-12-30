<?php
require_once __DIR__ . '/includes/fungsi.php';
redirect(user_id() ? 'dashboard.php' : 'login.php');
