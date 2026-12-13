<?php
// Tries SERVER1 first, then SERVER2. Only the one that accepts writes is used.
function getDbConnection(): PDO
{
        $dsn = 'pgsql:host=100.125.99.114,100.104.117.96;port=5432;dbname=gym_db;'
         . 'target_session_attrs=read-write;connect_timeout=3';

    return new PDO($dsn, 'gym_admin', 'gym_admin_pass', [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}