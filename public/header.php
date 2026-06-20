<?php
// public/header.php - Shared Navigation and UI Header with API Key configuration
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Handle API key updates via POST in header to save session state easily
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save_key') {
    $_SESSION['gemini_api_key'] = trim($_POST['gemini_api_key']);
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

$api_key = isset($_SESSION['gemini_api_key']) ? $_SESSION['gemini_api_key'] : '';
$has_api_key = !empty($api_key);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GovMind AI – Autonomous Government Opportunity Platform</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Custom styling -->
    <link href="assets/css/custom.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <i class="bi bi-cpu-fill text-info me-2 fs-3"></i>
            <span class="navbar-brand-text text-white">GovMind <span class="gradient-text">AI</span></span>
        </a>
        <button class="navbar-expand-lg navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link nav-link-custom <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">
                        <i class="bi bi-chat-left-dots me-1"></i> Assistant Chat
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-custom <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
                        <i class="bi bi-speedometer2 me-1"></i> Citizen Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-custom <?php echo basename($_SERVER['PHP_SELF']) == 'schemes.php' ? 'active' : ''; ?>" href="schemes.php">
                        <i class="bi bi-bank me-1"></i> Browse Schemes
                    </a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-2 ms-lg-3 mt-3 mt-lg-0">
                <?php if ($has_api_key): ?>
                    <span class="api-key-badge cursor-pointer" data-bs-toggle="modal" data-bs-target="#apiKeyModal">
                        <i class="bi bi-shield-check me-1"></i> Gemini API Connected
                    </span>
                <?php else: ?>
                    <span class="api-key-missing cursor-pointer" data-bs-toggle="modal" data-bs-target="#apiKeyModal">
                        <i class="bi bi-shield-exclamation me-1"></i> Gemini API (Mock Mode)
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- API Key Configuration Modal -->
<div class="modal fade" id="apiKeyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-panel text-white" style="background: #12131a; border: 1px solid rgba(255,255,255,0.1);">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title font-outfit"><i class="bi bi-key-fill text-info me-2"></i>Configure Gemini API Key</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                <input type="hidden" name="action" value="save_key">
                <div class="modal-body py-4">
                    <p class="text-muted small">
                        To run live agent profiling and recommendation conversations, enter your Google Gemini API key. 
                        If left blank, the application operates in <strong>Mock Agent Mode</strong> using local rule matching.
                    </p>
                    <div class="mb-3">
                        <label for="gemini_api_key" class="form-label small text-muted">Gemini API Key</label>
                        <input type="password" class="form-control chat-input" id="gemini_api_key" name="gemini_api_key" 
                               value="<?php echo htmlspecialchars($api_key); ?>" placeholder="AIzaSy...">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gradient">Save Configuration</button>
                </div>
            </form>
        </div>
    </div>
</div>
