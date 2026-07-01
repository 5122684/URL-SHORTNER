<?php
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['install'])) {
    try {
        // First, connect to MySQL without database
        $pdo = new PDO("mysql:host=localhost", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Create database
        $pdo->exec("CREATE DATABASE IF NOT EXISTS url_shortener_db");
        
        // Now connect to the newly created database
        $pdo = new PDO("mysql:host=localhost;dbname=url_shortener_db", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Read and execute schema
        $schema = file_get_contents('schema.sql');
        
        // Split by semicolon and execute each statement
        $statements = array_filter(array_map('trim', explode(';', $schema)));
        
        foreach ($statements as $statement) {
            if (!empty($statement)) {
                $pdo->exec($statement);
            }
        }
        
        $message = "✅ Database installed successfully! Tables created.";
    } catch (PDOException $e) {
        $error = "❌ Error: " . $e->getMessage();
    }
} else {
    // Just for display, don't require config yet
    if (file_exists('includes/config.php')) {
        require_once 'includes/config.php';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="LinkShort Installation Wizard — set up your database and get started with premium URL shortening.">
    <title>Setup | URL Shortener</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style_new.css?v=10">
</head>
<body>
    <div class="install-page">
        <div class="install-container">
            <div class="install-card">
                <div class="install-header">
                    <div class="install-logo">
                        <div class="logo-icon"><i data-lucide="link" size="32"></i></div>
                        <h1>LinkShort</h1>
                    </div>
                    <p class="install-subtitle">Setup Wizard</p>
                </div>

                <div class="install-progress">
                    <div class="progress-step active">
                        <div class="progress-dot"></div>
                        <span>Database</span>
                    </div>
                    <div class="progress-line"></div>
                    <div class="progress-step <?php echo $message ? 'active' : ''; ?>">
                        <div class="progress-dot"></div>
                        <span>Complete</span>
                    </div>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-success">
                        <div class="alert-icon"><i data-lucide="check-circle"></i></div>
                        <p><?php echo $message; ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <div class="alert-icon"><i data-lucide="x-circle"></i></div>
                        <p><?php echo $error; ?></p>
                    </div>
                <?php endif; ?>

                <div class="install-body">
                    <div class="install-info">
                        <h3><i data-lucide="database"></i> Database Setup</h3>
                        <p>Click the button below to automatically create the database and required tables.</p>
                    </div>

                    <form method="GET">
                        <input type="hidden" name="install" value="1">
                        <button type="submit" class="btn-primary btn-install">
                            <i data-lucide="download"></i> Install Database
                        </button>
                    </form>
                </div>

                <div class="install-footer-info">
                    <h4>After installation you can:</h4>
                    <div class="install-features">
                        <div class="install-feature">
                            <i data-lucide="check"></i>
                            <span>Create short links</span>
                        </div>
                        <div class="install-feature">
                            <i data-lucide="check"></i>
                            <span>Track analytics</span>
                        </div>
                        <div class="install-feature">
                            <i data-lucide="check"></i>
                            <span>Manage your links</span>
                        </div>
                    </div>
                    <a href="index.php" class="btn-secondary">
                        <i data-lucide="home"></i> Go to Home
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>lucide.createIcons();</script>
    <script src="assets/js/main.js"></script>
</body>
</html>