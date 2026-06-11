<?php
require_once '../config.php';
logout();
redirect('login.php', 'You have been logged out.', 'success');