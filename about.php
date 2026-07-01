<?php
require_once 'includes/config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About | URL Shortener</title>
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
                <a href="about.php" class="active">About</a>
            </nav>
        </div>
    </div>

    <div class="container">
        <div class="shortener-card" style="max-width: 800px; margin: 60px auto;">
            <h1 style="font-size: 2.5rem; margin-bottom: 30px; background: linear-gradient(135deg, #7c3aed 0%, #06b6d4 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">About LinkShort</h1>

            <h2 style="font-size: 1.5rem; color: var(--text-main); margin-top: 30px; margin-bottom: 15px;">🎯 Our Mission</h2>
            <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 20px;">
                LinkShort is a modern, fast, and reliable URL shortener that helps you create short, memorable links for sharing. 
                Whether you're sharing links on social media, in emails, or in presentations, LinkShort makes it simple and elegant.
            </p>

            <h2 style="font-size: 1.5rem; color: var(--text-main); margin-top: 30px; margin-bottom: 15px;">✨ Features</h2>
            <ul style="color: var(--text-muted); line-height: 2; margin-bottom: 20px; margin-left: 25px;">
                <li>⚡ Instant URL shortening</li>
                <li>🔗 Custom aliases for personalized links</li>
                <li>📊 Real-time analytics and click tracking</li>
                <li>🌍 Geo-location analytics (Future)</li>
                <li>🔒 Secure and privacy-focused</li>
                <li>📱 Fully responsive design</li>
                <li>🎨 Beautiful, modern UI/UX</li>
            </ul>

            <h2 style="font-size: 1.5rem; color: var(--text-main); margin-top: 30px; margin-bottom: 15px;">🚀 Getting Started</h2>
            <div style="background: rgba(124, 58, 237, 0.05); border-left: 4px solid var(--primary-color); padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                <ol style="color: var(--text-muted); line-height: 2; margin-left: 25px;">
                    <li>Go to the <a href="index.php" style="color: var(--primary-color); text-decoration: none; font-weight: 600;">Shorten page</a></li>
                    <li>Enter your long URL</li>
                    <li>Optionally add a custom alias and title</li>
                    <li>Click "Shorten URL"</li>
                    <li>Copy your short link and share it!</li>
                </ol>
            </div>

            <h2 style="font-size: 1.5rem; color: var(--text-main); margin-top: 30px; margin-bottom: 15px;">📈 Analytics</h2>
            <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 20px;">
                Track the performance of your short links with detailed analytics. See how many people clicked your links, 
                when they clicked, and from where. Use this data to optimize your sharing strategy.
            </p>

            <h2 style="font-size: 1.5rem; color: var(--text-main); margin-top: 30px; margin-bottom: 15px;">🔐 Security & Privacy</h2>
            <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 20px;">
                Your data is important to us. We use industry-standard security practices to protect your information. 
                All shortened links and analytics data are stored securely in our database.
            </p>

            <h2 style="font-size: 1.5rem; color: var(--text-main); margin-top: 30px; margin-bottom: 15px;">💡 Tips for Better Links</h2>
            <ul style="color: var(--text-muted); line-height: 2; margin-bottom: 20px; margin-left: 25px;">
                <li>Use descriptive titles so you remember what each link is for</li>
                <li>Create custom aliases that are easy to remember and type</li>
                <li>Check your analytics regularly to see what's working</li>
                <li>Share your links on social media, emails, and other channels</li>
            </ul>

            <div style="background: rgba(6, 182, 212, 0.1); border: 1px solid rgba(6, 182, 212, 0.3); padding: 25px; border-radius: 14px; text-align: center; margin-top: 40px;">
                <h3 style="color: var(--text-main); margin-bottom: 15px;">Ready to shorten your links?</h3>
                <a href="index.php" class="btn-primary" style="display: inline-block;">Get Started Now</a>
            </div>
        </div>
    </div>
    <script src="assets/js/main.js"></script>
</body>
</html>