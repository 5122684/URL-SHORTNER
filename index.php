<?php
require_once 'includes/config.php';

$error = '';
$success = '';
$short_url = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $original_url = cleanInput($_POST['original_url'] ?? '');
    $custom_alias = cleanInput($_POST['custom_alias'] ?? '');
    $title = cleanInput($_POST['title'] ?? '');
    
    if (empty($original_url)) {
        $error = "Please enter a URL";
    } elseif (!validateURL($original_url)) {
        $error = "Invalid URL format. Please use http:// or https://";
    } else {
        // Generate short code
        $short_code = generateShortCode();
        
        // Check if custom alias is provided
        $alias_to_use = $short_code;
        if (!empty($custom_alias)) {
            if (!isValidCustomAlias($custom_alias)) {
                $error = "Custom alias can only contain letters, numbers, hyphens, and underscores (max 50 chars)";
            } else {
                // Check if alias already exists
                $check = $pdo->prepare("SELECT id FROM urls WHERE custom_alias = ?");
                $check->execute([$custom_alias]);
                if ($check->rowCount() > 0) {
                    $error = "This custom alias is already taken";
                } else {
                    $alias_to_use = $custom_alias;
                }
            }
        }
        
        if (empty($error)) {
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO urls (original_url, short_code, custom_alias, title)
                    VALUES (?, ?, ?, ?)
                ");
                
                if ($stmt->execute([
                    $original_url,
                    $short_code,
                    !empty($custom_alias) ? $custom_alias : null,
                    !empty($title) ? $title : null
                ])) {
                    $short_url = SITE_URL . '/' . $alias_to_use;
                    $success = "Short URL created successfully!";
                } else {
                    $error = "Failed to create short URL. Please try again.";
                }
            } catch (PDOException $e) {
                $error = "Database error: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="LinkShort — Free, fast, and beautiful URL shortener. Create short, memorable, and trackable links in seconds with powerful analytics.">
    <title>LinkShort | Shorten, Share & Track Your Links</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style_new.css?v=10">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <!-- ═══════════ NAVBAR ═══════════ -->
    <div class="navbar glass-nav">
        <div class="navbar-content">
            <div class="navbar-logo">
                <h2>
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="url(#logoGrad)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <defs><linearGradient id="logoGrad" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#39ff14"/><stop offset="100%" stop-color="#000000"/></linearGradient></defs>
                        <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
                        <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
                    </svg>
                    <span class="logo-text">Link<span class="gradient-text">Short</span></span>
                </h2>
            </div>
            <button class="nav-toggle" id="navToggle" aria-label="Toggle menu"><span></span><span></span><span></span></button>
            <nav class="navbar-links" id="navLinks">
                <a href="index.php" class="active">Shorten</a>
                <a href="dashboard.php">Dashboard</a>
                <a href="about.php">About</a>
            </nav>
        </div>
    </div>

    <!-- ═══════════ HERO ═══════════ -->
    <div class="hero-section">
        <div class="hero-grid"></div>
        <div class="hero-shape hero-shape-1"></div>
        <div class="hero-shape hero-shape-2"></div>
        <div class="hero-shape hero-shape-3"></div>
        <div class="hero-content">
            <div class="hero-badge"><span class="badge-dot"></span> Free &amp; Open Source</div>
            <h1>Transform Your Long URLs Into <span class="gradient-shift">Magic Links</span></h1>
            <p>Create short, memorable, and trackable links in seconds. Powerful analytics included.</p>
        </div>
    </div>

    <!-- ═══════════ SHORTENER CARD ═══════════ -->
    <div class="container">
        <div class="card-glow">
            <div class="shortener-card">
                <div class="card-header-section">
                    <h2>Shorten Your URL</h2>
                    <p>Paste your long URL below</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <span>❌</span>
                        <p><?php echo $error; ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <span>✅</span>
                        <p><?php echo $success; ?></p>
                    </div>
                    <div class="result-box">
                        <label>Your Short URL:</label>
                        <div class="result-display">
                            <input type="text" value="<?php echo htmlspecialchars($short_url); ?>" readonly id="shortUrlInput">
                            <button class="btn-copy" onclick="copyToClipboard()"><i data-lucide="copy"></i> Copy</button>
                        </div>
                    </div>
                <?php endif; ?>

                <form method="POST" class="shortener-form">
                    <div class="form-group">
                        <label>Original URL</label>
                        <div class="input-icon-wrapper">
                            <i data-lucide="globe" class="input-icon"></i>
                            <input type="url" name="original_url" placeholder="https://example.com/very/long/url" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Custom Alias (Optional)</label>
                            <div class="input-icon-wrapper">
                                <i data-lucide="at-sign" class="input-icon"></i>
                                <input type="text" name="custom_alias" placeholder="my-awesome-link">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Title (Optional)</label>
                            <div class="input-icon-wrapper">
                                <i data-lucide="type" class="input-icon"></i>
                                <input type="text" name="title" placeholder="Link title">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary btn-full"><i data-lucide="zap"></i> Shorten URL</button>
                </form>
            </div>
        </div>
    </div>

    <!-- ═══════════ FEATURES ═══════════ -->
    <section class="features-section">
        <div class="section-header">
            <h2>Why Choose LinkShort?</h2>
            <p>Everything you need to manage your links</p>
        </div>
        <div class="features">
            <div class="feature">
                <div class="feature-icon"><i data-lucide="zap"></i></div>
                <h3>Instant</h3>
                <p>Create short links in seconds with zero friction and lightning-fast redirects.</p>
            </div>
            <div class="feature">
                <div class="feature-icon"><i data-lucide="bar-chart-3"></i></div>
                <h3>Analytics</h3>
                <p>Track every click with detailed real-time analytics and engagement metrics.</p>
            </div>
            <div class="feature">
                <div class="feature-icon"><i data-lucide="shield-check"></i></div>
                <h3>Secure</h3>
                <p>Enterprise-grade security keeps your data and links safe around the clock.</p>
            </div>
            <div class="feature">
                <div class="feature-icon"><i data-lucide="link"></i></div>
                <h3>Custom Aliases</h3>
                <p>Brand your links with memorable custom aliases that stand out.</p>
            </div>
        </div>
    </section>

    <!-- ═══════════ STATS BANNER ═══════════ -->
    <section class="stats-banner">
        <div class="stats-banner-content">
            <div class="banner-stat"><h3>10K+</h3><p>Links Created</p></div>
            <div class="banner-stat"><h3>50K+</h3><p>Total Clicks</p></div>
            <div class="banner-stat"><h3>99.9%</h3><p>Uptime</p></div>
            <div class="banner-stat"><h3>Free</h3><p>Forever</p></div>
        </div>
    </section>

    <!-- ═══════════ FOOTER ═══════════ -->
    <footer class="site-footer">
        <div class="footer-content">
            <div class="footer-brand">
                <h3>LinkShort</h3>
                <p>Fast, reliable, and beautiful URL shortener.</p>
            </div>
            <div class="footer-links">
                <div class="footer-col">
                    <h4>Product</h4>
                    <a href="index.php">Shorten URL</a>
                    <a href="dashboard.php">Dashboard</a>
                    <a href="about.php">About</a>
                </div>
                <div class="footer-col">
                    <h4>Features</h4>
                    <a href="#">Analytics</a>
                    <a href="#">Custom Aliases</a>
                    <a href="#">API Access</a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 LinkShort. Built with 💜</p>
        </div>
    </footer>

    <!-- ═══════════ SCRIPTS ═══════════ -->
    <script>
        // ── Toast Notification System ──
        function showToast(message, type = 'success') {
            const existing = document.querySelector('.toast');
            if (existing) existing.remove();

            const toast = document.createElement('div');
            toast.className = `toast toast-${type}`;
            toast.innerHTML = `
                <div class="toast-icon">${type === 'success' ? '✓' : '✕'}</div>
                <span>${message}</span>
            `;
            document.body.appendChild(toast);

            requestAnimationFrame(() => toast.classList.add('toast-show'));
            setTimeout(() => {
                toast.classList.remove('toast-show');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        // ── Copy to Clipboard ──
        function copyToClipboard() {
            const input = document.getElementById('shortUrlInput');
            navigator.clipboard.writeText(input.value).then(() => {
                showToast('Link copied to clipboard!');
                const btn = document.querySelector('.btn-copy');
                btn.innerHTML = '<i data-lucide="check"></i> Copied!';
                lucide.createIcons();
                setTimeout(() => {
                    btn.innerHTML = '<i data-lucide="copy"></i> Copy';
                    lucide.createIcons();
                }, 2000);
            });
        }

        // ── Mobile Nav Toggle ──
        document.getElementById('navToggle')?.addEventListener('click', function() {
            document.getElementById('navLinks').classList.toggle('nav-open');
            this.classList.toggle('active');
        });

        // ── Initialize Lucide Icons ──
        lucide.createIcons();

        // ── Staggered Load Animations ──
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.feature, .banner-stat').forEach((el, i) => {
                el.style.animationDelay = `${i * 0.1}s`;
            });
        });
    </script>
    <script src="assets/js/main.js"></script>