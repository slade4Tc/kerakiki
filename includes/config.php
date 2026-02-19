<?php
// InfinityFree / production credentials
const DB_HOST = 'localhost';
const DB_NAME = 'your_database_name';
const DB_USER = 'your_database_user';
const DB_PASS = 'your_database_password';

const SITE_URL = '';
const UPLOAD_DIR = __DIR__ . '/../uploads/';
const UPLOAD_URL = 'uploads/';
const MAX_UPLOAD_SIZE = 5 * 1024 * 1024;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
