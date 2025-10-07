<?php
// Define the SQL table names and their corresponding SQL files
$tables = [
    'users' => 'auth/users.sql',
    'logs' => 'auth/logs.sql',
    'participants' => 'quiz/participants.sql',
    'results' => 'quiz/results.sql',
    'schools' => 'quiz/schools.sql',
    'visitors' => 'auth/visitors.sql',
    // Add more tables as needed
];

// Migrate tables
$migrate = Migrator::migrate($tables);

echo json_encode($migrate);

