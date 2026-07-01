<?php

try {
    $db = new PDO('sqlite:sports.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $db->exec("CREATE TABLE IF NOT EXISTS matches (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        sport TEXT,
        team_home TEXT,
        team_away TEXT,
        score_home INTEGER,
        score_away INTEGER,
        match_date TEXT,
        notes TEXT
    )");

    echo "Database ready. 'matches' table is set up.\n";
} catch (PDOException $e) {
    fwrite(STDERR, "Initialization failed: " . $e->getMessage() . "\n");
    exit(1);
}
