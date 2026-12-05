<?php
// SQLite Database Initialization
function getDB() {
    $dbPath = __DIR__ . '/lspd.db';
    $db = new SQLite3($dbPath);
    $db->exec("CREATE TABLE IF NOT EXISTS admins (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Insert default admin if not exists
    $stmt = $db->prepare("SELECT COUNT(*) as cnt FROM admins WHERE username = :u");
    $stmt->bindValue(':u', 'admin', SQLITE3_TEXT);
    $result = $stmt->execute()->fetchArray();
    if ($result['cnt'] == 0) {
        $hash = password_hash('julius123', PASSWORD_DEFAULT);
        $stmt2 = $db->prepare("INSERT INTO admins (username, password) VALUES (:u, :p)");
        $stmt2->bindValue(':u', 'admin', SQLITE3_TEXT);
        $stmt2->bindValue(':p', $hash, SQLITE3_TEXT);
        $stmt2->execute();
    }
    return $db;
}

function authenticateUser($username, $password) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM admins WHERE username = :u");
    $stmt->bindValue(':u', $username, SQLITE3_TEXT);
    $result = $stmt->execute()->fetchArray(SQLITE3_ASSOC);
    if ($result && password_verify($password, $result['password'])) {
        return $result;
    }
    return false;
}
?>
