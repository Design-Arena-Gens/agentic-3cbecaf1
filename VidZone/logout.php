<?php
require_once __DIR__ . '/common/functions.php';
session_unset();
session_destroy();
redirect_with_message('index.php', 'You have been signed out.', 'info');
