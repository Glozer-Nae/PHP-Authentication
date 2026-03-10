<?php
session_start();

// ACCESS RESTRICTION: Redirect to form if session data does not exist
if (!isset($_SESSION['name']) || !isset($_SESSION['email'])) {
    header('Location: form.php');
    exit();
}

// Retrieve session data (already validated to exist above)
$sessionName  = $_SESSION['name'];
$sessionEmail = $_SESSION['email'];

// Retrieve cookie data (may or may not exist)
$cookieName = isset($_COOKIE['user_name']) ? $_COOKIE['user_name'] : null;

// Format current date/time for display
$loginTime = date('F j, Y  ·  g:i A');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard – PHP Auth Demo</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            padding: 32px 20px;
            color: #ffffff;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        /* Top bar */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 36px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .brand {
            font-size: 20px;
            font-weight: 700;
            color: rgba(255,255,255,0.85);
            letter-spacing: 0.5px;
        }

        .brand span { color: #e94560; }

        .logout-btn {
            display: inline-block;
            padding: 10px 22px;
            background: rgba(233, 69, 96, 0.15);
            border: 1px solid rgba(233, 69, 96, 0.4);
            border-radius: 8px;
            color: #ff6b8a;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.2s, transform 0.2s;
        }

        .logout-btn:hover {
            background: rgba(233, 69, 96, 0.3);
            transform: translateY(-1px);
        }

        /* Welcome hero */
        .hero {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
            padding: 40px 36px;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -60px;
            right: -60px;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(233,69,96,0.15) 0%, transparent 70%);
            border-radius: 50%;
        }

        .avatar {
            width: 72px;
            height: 72px;
            background: linear-gradient(135deg, #e94560, #0f3460);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: 30px;
            font-weight: 800;
            margin-bottom: 8px;
            line-height: 1.2;
        }

        .hero h1 .name { color: #e94560; }

        .hero .timestamp {
            color: rgba(255,255,255,0.4);
            font-size: 13px;
            margin-top: 6px;
        }

        .access-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 16px;
            padding: 6px 14px;
            background: rgba(52, 211, 153, 0.1);
            border: 1px solid rgba(52, 211, 153, 0.3);
            border-radius: 20px;
            color: #34d399;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* Data cards grid */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .data-card {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 14px;
            padding: 24px;
            transition: border-color 0.2s;
        }

        .data-card:hover { border-color: rgba(255,255,255,0.18); }

        .data-card .label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.4);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .data-card .value {
            font-size: 17px;
            font-weight: 600;
            color: #ffffff;
            word-break: break-all;
        }

        .data-card.session-card { border-top: 3px solid #4f86f7; }
        .data-card.cookie-card  { border-top: 3px solid #f7a94f; }
        .data-card.email-card   { border-top: 3px solid #a94ff7; }

        .data-card .source-tag {
            display: inline-block;
            margin-top: 10px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .session-tag { background: rgba(79,134,247,0.15); color: #4f86f7; }
        .cookie-tag  { background: rgba(247,169,79,0.15);  color: #f7a94f; }

        /* Info panel */
        .info-panel {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 14px;
            padding: 24px;
        }

        .info-panel h3 {
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: rgba(255,255,255,0.6);
            text-transform: uppercase;
            margin-bottom: 16px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            font-size: 14px;
        }

        .info-row:last-child { border-bottom: none; }
        .info-row .key   { color: rgba(255,255,255,0.45); }
        .info-row .val   { color: #ffffff; font-weight: 600; }
        .info-row .val.green { color: #34d399; }
        .info-row .val.yellow { color: #f7a94f; }
    </style>
</head>
<body>
    <div class="container">

        <!-- Top bar -->
        <div class="topbar">
            <div class="brand">PHP<span>Auth</span>Demo</div>
            <a href="logout.php" class="logout-btn">🚪 Logout</a>
        </div>

        <!-- Hero welcome -->
        <div class="hero">
            <div class="avatar">👤</div>
            <h1>Hello, <span class="name"><?= htmlspecialchars($sessionName) ?></span>!</h1>
            <p style="color:rgba(255,255,255,0.55); font-size:15px;">You have successfully authenticated and accessed the protected dashboard.</p>
            <p class="timestamp">🕐 Session active as of <?= $loginTime ?></p>
            <div class="access-badge">✓ &nbsp; Access Granted</div>
        </div>

        <!-- Data cards -->
        <div class="grid">

            <div class="data-card session-card">
                <div class="label">📦 Session · Name</div>
                <div class="value"><?= htmlspecialchars($sessionName) ?></div>
                <span class="source-tag session-tag">$_SESSION['name']</span>
            </div>

            <div class="data-card email-card">
                <div class="label">📧 Session · Email</div>
                <div class="value"><?= htmlspecialchars($sessionEmail) ?></div>
                <span class="source-tag" style="background:rgba(169,79,247,0.15);color:#a94ff7;">$_SESSION['email']</span>
            </div>

            <div class="data-card cookie-card">
                <div class="label">🍪 Cookie · Name</div>
                <?php if ($cookieName): ?>
                    <div class="value"><?= htmlspecialchars($cookieName) ?></div>
                    <span class="source-tag cookie-tag">$_COOKIE['user_name']</span>
                <?php else: ?>
                    <div class="value" style="color:rgba(255,255,255,0.3); font-size:14px;">Cookie not available<br><small>(may load on next request)</small></div>
                <?php endif; ?>
            </div>

        </div>

        <!-- Status info panel -->
        <div class="info-panel">
            <h3>🔍 Auth Status Overview</h3>
            <div class="info-row">
                <span class="key">Session started</span>
                <span class="val green">✓ Active</span>
            </div>
            <div class="info-row">
                <span class="key">$_SESSION['name'] set</span>
                <span class="val green">✓ <?= htmlspecialchars($sessionName) ?></span>
            </div>
            <div class="info-row">
                <span class="key">$_SESSION['email'] set</span>
                <span class="val green">✓ <?= htmlspecialchars($sessionEmail) ?></span>
            </div>
            <div class="info-row">
                <span class="key">$_COOKIE['user_name'] set</span>
                <?php if ($cookieName): ?>
                    <span class="val yellow">🍪 <?= htmlspecialchars($cookieName) ?></span>
                <?php else: ?>
                    <span class="val" style="color:rgba(255,255,255,0.4);">Pending (next page load)</span>
                <?php endif; ?>
            </div>
            <div class="info-row">
                <span class="key">Access method</span>
                <span class="val">Form submission → redirect</span>
            </div>
            <div class="info-row">
                <span class="key">Direct URL access (no session)</span>
                <span class="val" style="color:#e94560;">✗ Redirected to form.php</span>
            </div>
        </div>

    </div>
</body>
</html>