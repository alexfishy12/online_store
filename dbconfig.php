<?php 
    if (!defined("IN_CODE")){
        die("Not an entry point.");
    }
    $dbuser = getenv("DB_USER") ?: "store";
    $dbpass = getenv("DB_PASSWORD") ?: "";
    $dbname = getenv("DB_NAME") ?: "online_store";
    $dbserver = getenv("DB_HOST") ?: "localhost";
?>