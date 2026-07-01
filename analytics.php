<?php
require_once 'includes/config.php';

$url_id = isset($_GET['id']) ? intval($_GET['id']) : null;
$url = null;
$clicks = [];

if (!$url_id) {
    header("Location: dashboard.php");
    exit;
}

try {
    // Get URL details
    $stmt = $pdo->prepare("SELECT * FROM urls WHERE id = ?");
    $stmt->execute([$url_id]);
    $url = $stmt->fetch();
    
    if (!$url) {
        header("Location: dashboard.php");
        exit;
    }
    
    // Get recent clicks
    $stmt = $pdo->prepare("
        SELECT * FROM clicks WHERE url_id = ? 
        ORDER BY clicked_at DESC LIMIT 50
    ");
    $stmt->execute([$url_id]);
    $clicks = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}

$total_clicks = getClickStats($url_id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics | URL Shortener</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style_new.css?v=10">
</head>
<body>
    <div class="navbar">
        <div class="navbar-content">
            <div class="navbar-logo">
                <h2>🔗 LinkShort</h2>
            </div>
            <nav class="navbar-links">
                <a href="index.php">Shorten</a>
                <a href="dashboard.php">Dashboard</a>
                <a href="about.php">About</a>
            </nav>
        </div>
    </div>

    <div class="container">
        <div class="analytics-header">
            <div>
                <h1>Analytics</h1>
                <p class="short-link"><?php echo SITE_URL . '/' . ($url['custom_alias'] ?? $url['short_code']); ?></p>
            </div>
            <a href="dashboard.php" class="btn-primary-small">← Back to Dashboard</a>
        </div>

        <div class="analytics-grid">
            <div class="analytics-card">
                <div class="card-header">
                    <h3>📊 Total Clicks</h3>
                </div>
                <div class="card-value"><?php echo $total_clicks; ?></div>
            </div>

            <div class="analytics-card">
                <div class="card-header">
                    <h3>📅 Created</h3>
                </div>
                <div class="card-value" style="font-size: 1.2rem;">
                    <?php echo date('M d, Y h:i A', strtotime($url['created_at'])); ?>
                </div>
            </div>
        </div>

        <div class="analytics-section">
            <h2>Recent Clicks</h2>
            
            <?php if (empty($clicks)): ?>
                <div class="empty-state">
                    <p>No clicks yet. Share your link to get started!</p>
                </div>
            <?php else: ?>
                <div class="clicks-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>IP Address</th>
                                <th>Device</th>
                                <th>Referer</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($clicks as $click): ?>
                                <tr>
                                    <td><?php echo date('M d, Y h:i A', strtotime($click['clicked_at'])); ?></td>
                                    <td><code><?php echo htmlspecialchars($click['ip_address'] ?? 'N/A'); ?></code></td>
                                    <td><?php echo htmlspecialchars($click['device_type'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars(substr($click['referer'] ?? 'Direct', 0, 40)); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <div class="analytics-section">
            <h2>Link Information</h2>
            <div class="link-info-box">
                <div class="info-row">
                    <label>Original URL:</label>
                    <a href="<?php echo htmlspecialchars($url['original_url']); ?>" target="_blank" class="link-text">
                        <?php echo htmlspecialchars(substr($url['original_url'], 0, 80)); ?>
                    </a>
                </div>
                <div class="info-row">
                    <label>Title:</label>
                    <span><?php echo htmlspecialchars($url['title'] ?? 'No title'); ?></span>
                </div>
                <div class="info-row">
                    <label>Short Code:</label>
                    <code><?php echo htmlspecialchars($url['short_code']); ?></code>
                </div>
                <?php if ($url['custom_alias']): ?>
                    <div class="info-row">
                        <label>Custom Alias:</label>
                        <code><?php echo htmlspecialchars($url['custom_alias']); ?></code>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="assets/js/main.js"></script>
</body>
</html>