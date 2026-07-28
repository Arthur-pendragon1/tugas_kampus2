<?php
require_once __DIR__ . '/koneksi.php';

session_unset();
session_destroy();
redirect('login.php');
