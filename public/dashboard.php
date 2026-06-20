<?php
// public/dashboard.php - Citizen Profile Management and Recommendations Dashboard
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/../config/db.php';

$db = getDBConnection();
$user_id = 1;

// Handle profile updates via form post
$message_status = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_profile') {
    $age = !empty($_POST['age']) ? (int)$_POST['age'] : null;
    $state = !empty($_POST['state']) ? trim($_POST['state']) : null;
    $category = !empty($_POST['category']) ? trim($_POST['category']) : null;
    $annual_income = !empty($_POST['annual_income']) ? (float)$_POST['annual_income'] : null;
    $occupation = !empty($_POST['occupation']) ? trim($_POST['occupation']) : null;
    $gender = !empty($_POST['gender']) ? trim($_POST['gender']) : null;

    if ($db) {
        $stmt = $db->prepare("UPDATE citizen_profiles SET age = ?, state = ?, category = ?, annual_income = ?, occupation = ?, gender = ? WHERE user_id = ?");
        $stmt->execute([$age, $state, $category, $annual_income, $occupation, $gender, $user_id]);
        $message_status = "<div class='alert alert-success bg-success bg-opacity-10 text-success border border-success border-opacity-25'>Profile updated successfully! New scheme opportunities generated.</div>";
    } else {
        $_SESSION['mock_profile'] = [
            'age' => $age,
            'state' => $state,
            'category' => $category,
            'annual_income' => $annual_income,
            'occupation' => $occupation,
            'gender' => $gender
        ];
        $message_status = "<div class='alert alert-success bg-success bg-opacity-10 text-success border border-success border-opacity-25'>Mock Profile updated successfully! (Database offline)</div>";
    }
}

// Fetch user profile details
$profile = null;
if ($db) {
    $stmt = $db->prepare("SELECT * FROM citizen_profiles WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $profile = $stmt->fetch();
} else {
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

// Perform simple offline matching engine calculations to display matches
$schemes = [];
if ($db) {
    $stmt = $db->query("SELECT * FROM government_schemes");
    $schemes = $stmt->fetchAll();
} else {
    $schemes = [
        [
            'id' => 1, 'title' => 'Prime Minister Scholarship Scheme (PMSS)',
            'description' => 'Financial scholarship to support professional and technical degree education.',
            'category' => 'Student', 'benefit_details' => 'Scholarship of ₹3,000 per month for girls.',
            'link' => 'https://www.desw.gov.in/scholarship', 'min_age' => 17, 'max_age' => 25, 'max_income' => 600000.00,
            'eligible_occupations' => 'Student', 'eligible_genders' => 'All'
        ],
        [
            'id' => 3, 'title' => 'PM-KISAN (Pradhan Mantri Kisan Samman Nidhi)',
            'description' => 'An initiative providing assured income support of ₹6,000 per year.',
            'category' => 'Farmer', 'benefit_details' => 'Direct benefit transfer of ₹6,000 per year paid in three installments.',
            'link' => 'https://pmkisan.gov.in', 'min_age' => 18, 'max_age' => 100, 'max_income' => 9999999.00,
            'eligible_occupations' => 'Farmer', 'eligible_genders' => 'All'
        ],
        [
            'id' => 6, 'title' => 'Stand-Up India Scheme',
            'description' => 'Promotes greenfield enterprises for women and SC/ST communities.',
            'category' => 'Women Entrepreneur', 'benefit_details' => 'Bank loans between ₹10 lakh and ₹1 crore.',
            'link' => 'https://www.standupmitra.in', 'min_age' => 18, 'max_age' => 70, 'max_income' => 9999999.00,
            'eligible_occupations' => 'Entrepreneur,Business Owner', 'eligible_genders' => 'Female'
        ],
        [
            'id' => 8, 'title' => 'Pradhan Mantri Vaya Vandana Yojana (PMVVY)',
            'description' => 'Assured pension scheme for senior citizens.',
            'category' => 'Senior Citizen', 'benefit_details' => 'Assured interest rate return of 7.4% per annum.',
            'link' => 'https://www.licindia.in', 'min_age' => 60, 'max_age' => 120, 'max_income' => 9999999.00,
            'eligible_occupations' => 'Senior Citizen', 'eligible_genders' => 'All'
        ]
    ];
}

$recommendations = [];
foreach ($schemes as $scheme) {
    $eligible = true;
    $fail_reasons = [];

    if ($profile['age'] !== null) {
        if ($scheme['min_age'] !== null && $profile['age'] < $scheme['min_age']) {
            $eligible = false;
            $fail_reasons[] = "Age is below minimum requirement (" . $scheme['min_age'] . ").";
        }
        if ($scheme['max_age'] !== null && $profile['age'] > $scheme['max_age']) {
            $eligible = false;
            $fail_reasons[] = "Age exceeds maximum requirement (" . $scheme['max_age'] . ").";
        }
    }
    if ($profile['annual_income'] !== null && $scheme['max_income'] !== null && $profile['annual_income'] > $scheme['max_income']) {
        $eligible = false;
        $fail_reasons[] = "Household income exceeds limit (₹" . number_format($scheme['max_income']) . ").";
    }
    if ($profile['gender'] !== null && $scheme['eligible_genders'] !== 'All' && strcasecmp($profile['gender'], $scheme['eligible_genders']) !== 0) {
        $eligible = false;
        $fail_reasons[] = "Scheme only accepts " . $scheme['eligible_genders'] . " applicants.";
    }
    if ($profile['occupation'] !== null && !empty($scheme['eligible_occupations'])) {
        $allowed = array_map('trim', explode(',', strtolower($scheme['eligible_occupations'])));
        $user_occ = strtolower($profile['occupation']);
        $matched = false;
        foreach ($allowed as $item) {
            if (strpos($user_occ, $item) !== false || strpos($item, $user_occ) !== false) {
                $matched = true;
            }
        }
        if (!$matched) {
            $eligible = false;
            $fail_reasons[] = "Required occupation: " . $scheme['eligible_occupations'];
        }
    }

    $score = 0;
    $rationale = "";
    if ($eligible) {
        if ($profile['occupation'] && strcasecmp($profile['occupation'], $scheme['category']) === 0) {
            $score = 100;
            $rationale = "High-compatibility opportunity matching your specific target group.";
        } else {
            $score = 85;
            $rationale = "Perfect fit: User matches all critical thresholds.";
        }
    } else {
        $score = 0;
        $rationale = implode(" ", $fail_reasons);
    }

    if ($score > 0) {
        $recommendations[] = array_merge($scheme, [
            'match_score' => $score,
            'match_rationale' => $rationale
        ]);
    }
}

usort($recommendations, function($a, $b) {
    return $b['match_score'] <=> $a['match_score'];
});

// Cache recommendations in database if active
if ($db) {
    $stmt = $db->prepare("DELETE FROM recommendations WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $stmt = $db->prepare("INSERT INTO recommendations (user_id, scheme_id, match_score, match_rationale) VALUES (?, ?, ?, ?)");
    foreach ($recommendations as $rec) {
        $stmt->execute([$user_id, $rec['id'], $rec['match_score'], $rec['match_rationale']]);
    }
}
?>

<div class="container py-4">
    <?php echo $message_status; ?>

    <div class="row g-4">
        
        <!-- Left: Edit Profile Form -->
        <div class="col-lg-5">
            <div class="glass-panel p-4">
                <h4 class="font-outfit mb-3"><i class="bi bi-pencil-square text-info me-2"></i>Update Profile Details</h4>
                <p class="text-muted small">Update your variables below. The eligibility engine will dynamically rerank opportunities.</p>
                
                <form method="POST" action="dashboard.php">
                    <input type="hidden" name="action" value="update_profile">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small text-muted">Age (Years)</label>
                            <input type="number" class="form-control chat-input" name="age" value="<?php echo htmlspecialchars($profile['age']); ?>" required min="1" max="120">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted">Gender</label>
                            <select class="form-select chat-input" name="gender" required>
                                <option value="Male" <?php echo $profile['gender'] === 'Male' ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo $profile['gender'] === 'Female' ? 'selected' : ''; ?>>Female</option>
                                <option value="Other" <?php echo $profile['gender'] === 'Other' ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small text-muted">Occupation Profile</label>
                            <select class="form-select chat-input" name="occupation" required>
                                <option value="Student" <?php echo $profile['occupation'] === 'Student' ? 'selected' : ''; ?>>Student</option>
                                <option value="Farmer" <?php echo $profile['occupation'] === 'Farmer' ? 'selected' : ''; ?>>Farmer</option>
                                <option value="Entrepreneur" <?php echo $profile['occupation'] === 'Entrepreneur' ? 'selected' : ''; ?>>Entrepreneur</option>
                                <option value="Senior Citizen" <?php echo $profile['occupation'] === 'Senior Citizen' ? 'selected' : ''; ?>>Senior Citizen</option>
                                <option value="Business Owner" <?php echo $profile['occupation'] === 'Business Owner' ? 'selected' : ''; ?>>Business Owner</option>
                                <option value="Unemployed" <?php echo $profile['occupation'] === 'Unemployed' ? 'selected' : ''; ?>>Unemployed</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted">State</label>
                            <input type="text" class="form-control chat-input" name="state" value="<?php echo htmlspecialchars($profile['state']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted">Category</label>
                            <select class="form-select chat-input" name="category" required>
                                <option value="General" <?php echo $profile['category'] === 'General' ? 'selected' : ''; ?>>General</option>
                                <option value="OBC" <?php echo $profile['category'] === 'OBC' ? 'selected' : ''; ?>>OBC</option>
                                <option value="SC" <?php echo $profile['category'] === 'SC' ? 'selected' : ''; ?>>SC</option>
                                <option value="ST" <?php echo $profile['category'] === 'ST' ? 'selected' : ''; ?>>ST</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small text-muted">Annual Household Income (INR)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-secondary text-white">₹</span>
                                <input type="number" class="form-control chat-input" name="annual_income" value="<?php echo htmlspecialchars($profile['annual_income']); ?>" required>
                            </div>
                        </div>
                        <div class="col-12 mt-4 text-end">
                            <button type="submit" class="btn btn-gradient w-100 py-2">
                                <i class="bi bi-arrow-repeat me-1"></i> Rerank My Opportunities
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Right: Recommendations List -->
        <div class="col-lg-7">
            <div class="glass-panel p-4 h-100">
                <h4 class="font-outfit mb-3"><i class="bi bi-award-fill text-warning me-2"></i>Personalized Opportunity Engine</h4>
                <p class="text-muted small">Based on your updated profile variables, the eligibility matcher has generated these target matches:</p>
                
                <?php if (empty($recommendations)): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-journal-x fs-1 mb-2"></i>
                        <p class="mb-0">No eligible opportunities found. Try adjusting your profile attributes (like income bounds or occupation).</p>
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($recommendations as $rec): ?>
                            <?php 
                            $badge_class = 'badge-match-low';
                            if ($rec['match_score'] >= 90) {
                                $badge_class = 'badge-match-high';
                            } elseif ($rec['match_score'] >= 60) {
                                $badge_class = 'badge-match-medium';
                            }
                            ?>
                            <div class="p-3 border rounded border-secondary bg-dark bg-opacity-50">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="mb-0 text-white font-outfit fs-6"><?php echo htmlspecialchars($rec['title']); ?></h5>
                                    <span class="badge <?php echo $badge_class; ?> px-2 py-1 rounded-pill">
                                        <?php echo $rec['match_score']; ?>% Match
                                    </span>
                                </div>
                                <p class="text-muted small mb-2 text-truncate-2"><?php echo htmlspecialchars($rec['description']); ?></p>
                                <div class="mb-3 small">
                                    <strong class="text-info">Benefits:</strong> <?php echo htmlspecialchars($rec['benefit_details']); ?>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted small fs-7"><i class="bi bi-tag-fill me-1"></i>Category: <?php echo htmlspecialchars($rec['category']); ?></span>
                                    <a href="<?php echo htmlspecialchars($rec['link']); ?>" target="_blank" class="btn btn-outline-info btn-sm px-3 rounded-pill">
                                        Apply Scheme <i class="bi bi-box-arrow-up-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
    </div>
</div>

<?php
require_once __DIR__ . '/footer.php';
?>
