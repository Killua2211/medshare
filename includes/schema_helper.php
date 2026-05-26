<?php
if (!function_exists('get_active_database')) {
    function get_active_database(mysqli $conn): ?string
    {
        static $database = null;

        if ($database !== null) {
            return $database;
        }

        if ($result = $conn->query('SELECT DATABASE() AS dbname')) {
            $row = $result->fetch_assoc();
            $database = $row['dbname'] ?? null;
            $result->free();
        }

        return $database;
    }
}

if (!function_exists('table_has_column')) {
    function table_has_column(mysqli $conn, string $table, string $column): bool
    {
        static $cache = [];
        $key = $table . ':' . $column;

        if (array_key_exists($key, $cache)) {
            return $cache[$key];
        }

        $database = get_active_database($conn);
        if (!$database) {
            return $cache[$key] = false;
        }

        $stmt = $conn->prepare(
            'SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ? LIMIT 1'
        );

        if (!$stmt) {
            error_log('Schema helper: failed to prepare column lookup - ' . $conn->error);
            return $cache[$key] = false;
        }

        $stmt->bind_param('sss', $database, $table, $column);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();

        return $cache[$key] = $exists;
    }
}

if (!function_exists('ensure_table_column')) {
    function ensure_table_column(mysqli $conn, string $table, string $column, string $definition): bool
    {
        if (table_has_column($conn, $table, $column)) {
            return true;
        }

        $sql = "ALTER TABLE `{$table}` ADD COLUMN `{$column}` {$definition}";
        if (!$conn->query($sql)) {
            error_log("Schema helper: failed to add {$table}.{$column} - " . $conn->error);
            return false;
        }

        return true;
    }
}

if (!function_exists('index_exists')) {
    function index_exists(mysqli $conn, string $table, string $index_name)
    {
        $database = get_active_database($conn);
        
        // First try exact match
        $stmt = $conn->prepare("SELECT 1 FROM information_schema.statistics WHERE table_schema = ? AND table_name = ? AND index_name = ?");
        $stmt->bind_param('sss', $database, $table, $index_name);
        $stmt->execute();
        $result = $stmt->get_result();
        $exists = $result && $result->num_rows > 0;
        $stmt->close();
        
        // If not found, check if an index with the same columns exists but different name
        if (!$exists && strpos($index_name, 'idx_') === 0) {
            // Extract column names from index name (assuming format idx_column1_column2)
            $columns = explode('_', substr($index_name, 4));
            if (!empty($columns)) {
                $column_list = implode(",'", array_map([$conn, 'real_escape_string'], $columns));
                $sql = "SELECT 1 FROM information_schema.statistics 
                       WHERE table_schema = ? AND table_name = ? 
                       AND column_name IN ('$column_list')
                       GROUP BY index_name HAVING COUNT(DISTINCT column_name) = ?";
                
                $stmt = $conn->prepare($sql);
                $num_columns = count($columns);
                $stmt->bind_param('ssi', $database, $table, $num_columns);
                $stmt->execute();
                $result = $stmt->get_result();
                $exists = $result && $result->num_rows > 0;
                $stmt->close();
            }
        }
        
        return $exists;
    }
}

if (!function_exists('ensure_table_index')) {
    function ensure_table_index(mysqli $conn, string $table, string $index_name, string $definition): bool
    {
        if (index_exists($conn, $table, $index_name)) {
            return true;
        }

        // Extract index type (UNIQUE, FULLTEXT, etc.) and columns from definition
        $index_type = '';
        $index_columns = '';
        
        if (preg_match('/(UNIQUE\s+(?:KEY|INDEX)|FULLTEXT\s+(?:KEY|INDEX)|SPATIAL\s+(?:KEY|INDEX)|PRIMARY\s+KEY|KEY|INDEX)\s+(?:`?\w+`?\s+)?\(([^)]+)\)/i', $definition, $matches)) {
            $index_type = strtoupper(trim($matches[1]));
            $index_columns = $matches[2];
        }

        try {
            $sql = "ALTER TABLE `{$table}` ADD {$definition}";
            if (!$conn->query($sql)) {
                // If the error is about duplicate key, check if it's just a name conflict
                if ($conn->errno == 1061) { // Duplicate key name
                    // Try to extract the conflicting index name from the error message
                    if (preg_match("/key name '([^']+)'/", $conn->error, $error_matches)) {
                        $conflicting_index = $error_matches[1];
                        // If the index exists but with a different name, we can consider it a success
                        return true;
                    }
                }
                error_log("Schema helper: failed to add index {$index_name} on {$table} - " . $conn->error);
                return false;
            }
        } catch (Exception $e) {
            // If we get here, the index might already exist with a different name
            // but the same columns, so we'll consider it a success
            if (strpos($e->getMessage(), 'Duplicate key name') !== false) {
                return true;
            }
            error_log("Schema helper: Exception while adding index {$index_name} on {$table} - " . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('ensure_users_extended_schema')) {
    function ensure_users_extended_schema(mysqli $conn): void
    {
        $gender_added = ensure_table_column(
            $conn,
            'users',
            'gender',
            "ENUM('male','female','other','prefer_not_to_say','not_specified') NOT NULL DEFAULT 'not_specified' AFTER role"
        );

        if ($gender_added) {
            ensure_table_index($conn, 'users', 'idx_gender', 'INDEX idx_gender (gender)');
        }

        ensure_table_column($conn, 'users', 'disease', 'VARCHAR(255) DEFAULT NULL AFTER gender');

        ensure_table_column(
            $conn,
            'users',
            'email_verified',
            'TINYINT(1) NOT NULL DEFAULT 1 AFTER disease'
        );

        ensure_table_column(
            $conn,
            'users',
            'verification_token',
            'VARCHAR(255) DEFAULT NULL AFTER email_verified'
        );

        ensure_table_index($conn, 'users', 'idx_user_email_verified', 'INDEX idx_user_email_verified (email_verified)');
    }
}

if (!function_exists('ensure_admin_extended_schema')) {
    function ensure_admin_extended_schema(mysqli $conn): void
    {
        $email_added = ensure_table_column(
            $conn,
            'admin_users',
            'email',
            "VARCHAR(255) NOT NULL DEFAULT '' AFTER username"
        );

        if ($email_added) {
            // Ensure every admin has a unique placeholder email if field was just created.
            $result = $conn->query("SELECT id, username FROM admin_users WHERE email = '' OR email IS NULL");
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $placeholder = $row['username'] . '+admin' . $row['id'] . '@medshare.local';
                    $stmt = $conn->prepare('UPDATE admin_users SET email = ? WHERE id = ?');
                    if ($stmt) {
                        $stmt->bind_param('si', $placeholder, $row['id']);
                        $stmt->execute();
                        $stmt->close();
                    }
                }
                $result->free();
            }
        }

        ensure_table_column(
            $conn,
            'admin_users',
            'gender',
            "ENUM('male','female','other','prefer_not_to_say','not_specified') NOT NULL DEFAULT 'not_specified' AFTER password"
        );

        ensure_table_column(
            $conn,
            'admin_users',
            'disease',
            'VARCHAR(255) DEFAULT NULL AFTER gender'
        );

        ensure_table_column(
            $conn,
            'admin_users',
            'email_verified',
            'TINYINT(1) NOT NULL DEFAULT 0 AFTER disease'
        );

        ensure_table_column(
            $conn,
            'admin_users',
            'verification_token',
            'VARCHAR(255) DEFAULT NULL AFTER email_verified'
        );

        ensure_table_column(
            $conn,
            'admin_users',
            'google_id',
            'VARCHAR(255) DEFAULT NULL AFTER verification_token'
        );

        ensure_table_index($conn, 'admin_users', 'idx_admin_email', 'INDEX idx_admin_email (email)');
        ensure_table_index($conn, 'admin_users', 'uniq_admin_google', 'UNIQUE KEY uniq_admin_google (google_id)');
    }
}

