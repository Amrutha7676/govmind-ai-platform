<?php
// public/index.php - Landing Page & Conversational Assistant
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/../config/db.php';

$db = getDBConnection();
$profile = null;
if ($db) {
    $stmt = $db->prepare("SELECT * FROM citizen_profiles WHERE user_id = 1");
    $stmt->execute();
    $profile = $stmt->fetch();
}

if (!$profile) {
    if (!isset($_SESSION['mock_profile'])) {
        $_SESSION['mock_profile'] = [
            'age' => 21,
            'state' => 'Maharashtra',
            'category' => 'General',
            'annual_income' => 180000.00,
            'occupation' => 'Student',
            'gender' => 'Female'
        ];
    }
    $profile = $_SESSION['mock_profile'];
}

// Calculate profile completion rate
$filled_fields = 0;
$total_fields = 6;
foreach (['age', 'state', 'category', 'annual_income', 'occupation', 'gender'] as $field) {
    if ($profile[$field] !== null && $profile[$field] !== '') {
        $filled_fields++;
    }
}
$completion_pct = round(($filled_fields / $total_fields) * 100);
?>

<div class="container-fluid py-4 px-md-5">
    <div class="row g-4">
        
        <!-- Left Column: Chat Assistant Interface -->
        <div class="col-lg-8">
            <div class="glass-panel chat-container d-flex flex-column h-100">
                <div class="p-3 border-bottom border-secondary d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0 font-outfit text-white">GovMind Opportunity Assistant</h4>
                        <small class="text-muted">Chat to discover scholarships, farming subsidies, and schemes.</small>
                    </div>
                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill">
                        <span class="spinner-grow spinner-grow-sm text-success me-1" role="status"></span> Active Agents
                    </span>
                </div>
                
                <!-- Chat History Area -->
                <div class="chat-history d-flex flex-column" id="chatHistory">
                    <div class="message-bubble message-agent">
                        Hello! I am the **GovMind AI Assistant**. I can help you discover government programs, subsidies, and scholarships you are eligible for. 
                        <br><br>
                        Could you tell me a bit about yourself? (e.g., <em>"I am a 21-year-old student from Maharashtra looking for degrees"</em> or <em>"I am a farmer looking for income schemes"</em>).
                    </div>
                </div>
                
                <!-- Chat Input Area -->
                <div class="chat-input-area">
                    <form id="chatForm" class="d-flex gap-2">
                        <input type="text" class="form-control chat-input flex-grow-1" id="chatInput" placeholder="Type your profile details or questions..." required autocomplete="off">
                        <button type="submit" class="btn btn-gradient px-4" id="sendBtn">
                            <i class="bi bi-send-fill"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Right Column: Real-time Profile Status & Matching Schemes -->
        <div class="col-lg-4">
            <div class="row g-4">
                
                <!-- 1. Real-time Citizen Profile Widget -->
                <div class="col-12">
                    <div class="glass-panel p-4">
                        <h5 class="font-outfit mb-3"><i class="bi bi-person-bounding-box text-info me-2"></i>Extracted Profile</h5>
                        
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1 small">
                                <span class="text-muted">Profile Completeness</span>
                                <span class="fw-bold text-info" id="profileCompletionText"><?php echo $completion_pct; ?>%</span>
                            </div>
                            <div class="progress progress-custom">
                                <div class="progress-bar progress-bar-custom" id="profileCompletionBar" role="progressbar" style="width: <?php echo $completion_pct; ?>%"></div>
                            </div>
                        </div>

                        <div class="row g-2">
                            <div class="col-6">
                                <div class="profile-stat-box">
                                    <div class="profile-stat-label">Occupation</div>
                                    <div class="profile-stat-value text-truncate" id="prof-occupation"><?php echo htmlspecialchars($profile['occupation'] ?: 'Not Specified'); ?></div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="profile-stat-box">
                                    <div class="profile-stat-label">Age</div>
                                    <div class="profile-stat-value" id="prof-age"><?php echo $profile['age'] ? htmlspecialchars($profile['age']) . ' yrs' : 'Not Specified'; ?></div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="profile-stat-box">
                                    <div class="profile-stat-label">State</div>
                                    <div class="profile-stat-value text-truncate" id="prof-state"><?php echo htmlspecialchars($profile['state'] ?: 'Not Specified'); ?></div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="profile-stat-box">
                                    <div class="profile-stat-label">Category</div>
                                    <div class="profile-stat-value" id="prof-category"><?php echo htmlspecialchars($profile['category'] ?: 'Not Specified'); ?></div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="profile-stat-box">
                                    <div class="profile-stat-label">Annual Income</div>
                                    <div class="profile-stat-value" id="prof-income"><?php echo $profile['annual_income'] !== null ? '₹' . number_format($profile['annual_income']) : 'Not Specified'; ?></div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="profile-stat-box">
                                    <div class="profile-stat-label">Gender</div>
                                    <div class="profile-stat-value" id="prof-gender"><?php echo htmlspecialchars($profile['gender'] ?: 'Not Specified'); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- 2. Real-time Scheme Match Board -->
                <div class="col-12">
                    <div class="glass-panel p-4">
                        <h5 class="font-outfit mb-3"><i class="bi bi-stars text-warning me-2"></i>Eligible Matching Schemes</h5>
                        <div id="matchingSchemesContainer" class="d-flex flex-column gap-3">
                            <!-- Dynamic items injected here via javascript -->
                            <div class="text-center py-4 text-muted small">
                                <i class="bi bi-info-circle me-1"></i> Schemes will populate dynamically as agents build your profile.
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
        
    </div>
</div>

<?php
require_once __DIR__ . '/footer.php';
?>
