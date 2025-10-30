<?php
try {
    if (!is_dir('database')) { mkdir('database', 0775, true); }
    $db = new PDO("sqlite:database/usuarios.db");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec("CREATE TABLE IF NOT EXISTS usuarios (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        usuario TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL
    )");
    echo "Éxito: La base de datos 'usuarios.db' y la tabla 'usuarios' han sido creadas.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>