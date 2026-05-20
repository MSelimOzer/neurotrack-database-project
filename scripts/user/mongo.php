<?php
// mongo.php – MongoDB connection helper using MongoDB\Driver\Manager
// Shared between user/ and admin/ directories

function get_mongo_collection(): MongoDB\Driver\Manager {
    $manager = new MongoDB\Driver\Manager("mongodb://localhost:27017");
    return $manager;
}

define('MONGO_DB',  'cognitive_db');
define('MONGO_COL', 'tickets');
