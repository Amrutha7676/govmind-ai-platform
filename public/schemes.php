<?php
// public/schemes.php - Scheme Catalog and Browser
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/../config/db.php';

$db = getDBConnection();

// Get search and category filter options
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';

$schemes = [];
if ($db) {
    // Dynamically build filtering query
    $query = "SELECT * FROM government_schemes WHERE 1=1";
    $params = [];
    
    if (!empty($search)) {
        $query .= " AND (title LIKE ? OR description LIKE ? OR benefit_details LIKE ?)";
        $search_term = "%$search%";
        $params[] = $search_term;
        $params[] = $search_term;
        $params[] = $search_term;
    }
    
    if (!empty($category)) {
        $query .= " AND category = ?";
        $params[] = $category;
    }
    
    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $schemes = $stmt->fetchAll();
} else {
    // Offline Mock catalog
    $mock_schemes = [
        [
            'id' => 1, 'title' => 'Prime Minister Scholarship Scheme (PMSS)',
            'description' => 'Financial scholarship to support professional and technical degree education (BE, B.Tech, MBBS, etc.) for kids of ex-servicemen.',
            'category' => 'Student', 'benefit_details' => 'Scholarship of ₹3,000 per month for girls.',
            'link' => '#', 'min_age' => 17, 'max_age' => 25, 'max_income' => 600000.00,
            'eligible_occupations' => 'Student', 'eligible_genders' => 'All'
        ],
        [
            'id' => 2, 'title' => 'National Means Cum Merit Scholarship',
            'description' => 'Financial assistance to meritorious students of economically weaker sections class VIII to arrest dropouts.',
            'category' => 'Student', 'benefit_details' => 'Scholarship of ₹12,000 per annum from Class IX to XII.',
            'link' => '#', 'min_age' => 12, 'max_age' => 16, 'max_income' => 350000.00,
            'eligible_occupations' => 'Student', 'eligible_genders' => 'All'
        ],
        [
            'id' => 3, 'title' => 'PM-KISAN (Pradhan Mantri Kisan Samman Nidhi)',
            'description' => 'Assures minimum income support of ₹6,000 per year to all landholding farmer families.',
            'category' => 'Farmer', 'benefit_details' => '₹6,000 per year paid in three equal installments of ₹2,000.',
            'link' => '#', 'min_age' => 18, 'max_age' => 100, 'max_income' => 9999999.00,
            'eligible_occupations' => 'Farmer', 'eligible_genders' => 'All'
        ],
        [
            'id' => 4, 'title' => 'PM Fasal Bima Yojana (PMFBY)',
            'description' => 'Provides financial support and insurance coverage to farmers suffering crop loss/damage.',
            'category' => 'Farmer', 'benefit_details' => 'Insurance cover against crop failure with low premium rates.',
            'link' => '#', 'min_age' => 18, 'max_age' => 100, 'max_income' => 9999999.00,
            'eligible_occupations' => 'Farmer', 'eligible_genders' => 'All'
        ],
        [
            'id' => 5, 'title' => 'Pradhan Mantri Kaushal Vikas Yojana (PMKVY)',
            'description' => 'Skill certification scheme aiming to enable youth to take up industry-relevant training.',
            'category' => 'Job Seeker', 'benefit_details' => 'Free skill training, placement assistance, and a certificate reward of ₹8,000.',
            'link' => '#', 'min_age' => 15, 'max_age' => 45, 'max_income' => 9999999.00,
            'eligible_occupations' => 'Unemployed,Job Seeker', 'eligible_genders' => 'All'
        ],
        [
            'id' => 6, 'title' => 'Stand-Up India Scheme',
            'description' => 'Promotes greenfield loans for women and SC/ST entrepreneur setups.',
            'category' => 'Women Entrepreneur', 'benefit_details' => 'Loans between ₹10 lakh and ₹1 crore covering project cost.',
            'link' => '#', 'min_age' => 18, 'max_age' => 70, 'max_income' => 9999999.00,
            'eligible_occupations' => 'Entrepreneur,Business Owner', 'eligible_genders' => 'Female'
        ],
        [
            'id' => 7, 'title' => 'Mudra Loan Yojana for Women (Mahila Udyami Scheme)',
            'description' => 'Collateral-free business loans up to ₹10 Lakh for women entrepreneurs.',
            'category' => 'Women Entrepreneur', 'benefit_details' => 'Loans up to ₹10 Lakh with discounted interest rates.',
            'link' => '#', 'min_age' => 18, 'max_age' => 65, 'max_income' => 9999999.00,
            'eligible_occupations' => 'Entrepreneur,Business Owner', 'eligible_genders' => 'Female'
        ],
        [
            'id' => 8, 'title' => 'Pradhan Mantri Vaya Vandana Yojana (PMVVY)',
            'description' => 'Pension scheme for senior citizens offering an assured rate of return.',
            'category' => 'Senior Citizen', 'benefit_details' => 'Assured interest rate return of 7.4% per annum.',
            'link' => '#', 'min_age' => 60, 'max_age' => 120, 'max_income' => 9999999.00,
            'eligible_occupations' => 'Senior Citizen', 'eligible_genders' => 'All'
        ],
        [
            'id' => 9, 'title' => 'PM Mudra Yojana (PMMY)',
            'description' => 'Provides loans up to ₹10 Lakh to micro/small enterprises.',
            'category' => 'Business Owner', 'benefit_details' => 'Loans up to ₹10 Lakh without collateral.',
            'link' => '#', 'min_age' => 18, 'max_age' => 65, 'max_income' => 9999999.00,
            'eligible_occupations' => 'Entrepreneur,Business Owner', 'eligible_genders' => 'All'
        ]
    ];

    // Filter in PHP for local mock compatibility
    foreach ($mock_schemes as $scheme) {
        $match = true;
        if (!empty($category) && $scheme['category'] !== $category) {
            $match = false;
        }
        if (!empty($search)) {
            $term = strtolower($search);
            if (
                strpos(strtolower($scheme['title']), $term) === false &&
                strpos(strtolower($scheme['description']), $term) === false &&
                strpos(strtolower($scheme['benefit_details']), $term) === false
            ) {
                $match = false;
            }
        }
        if ($match) {
            $schemes[] = $scheme;
        }
    }
}

// Categories list helper
$categories = ['Student', 'Farmer', 'Job Seeker', 'Women Entrepreneur', 'Senior Citizen', 'Business Owner'];
?>

<div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="font-outfit text-white mb-1"><i class="bi bi-collection-fill text-info me-2"></i>Welfare Scheme Directory</h2>
            <p class="text-muted mb-0 small">Browse and search all available welfare programs, funding options, and subsidies.</p>
        </div>
    </div>

    <!-- Search & Filter Card -->
    <div class="glass-panel p-4 mb-4">
        <form method="GET" action="schemes.php" class="row g-3">
            <div class="col-md-5">
                <label class="form-label small text-muted">Keyword Search</label>
                <div class="input-group">
                    <span class="input-group-text bg-dark border-secondary text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control chat-input" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search titles, descriptions, benefits...">
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label small text-muted">Filter by Target Group</label>
                <select class="form-select chat-input" name="category">
                    <option value="">-- All Target Groups --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat; ?>" <?php echo $category === $cat ? 'selected' : ''; ?>><?php echo $cat; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-gradient w-100 py-2">
                    Filter Directory
                </button>
            </div>
        </form>
    </div>

    <!-- Schemes Grid -->
    <div class="row g-4">
        <?php if (empty($schemes)): ?>
            <div class="col-12 text-center py-5 text-muted glass-panel">
                <i class="bi bi-search fs-1 mb-2 d-block"></i>
                <p>No schemes matched your search or category filters.</p>
                <a href="schemes.php" class="btn btn-outline-info rounded-pill mt-2">Clear Filters</a>
            </div>
        <?php else: ?>
            <?php foreach ($schemes as $scheme): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="glass-panel p-4 h-100 d-flex flex-column justify-content-between scheme-card border border-secondary">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-info bg-opacity-10 text-info px-2 py-1 rounded-pill small">
                                    <?php echo htmlspecialchars($scheme['category']); ?>
                                </span>
                            </div>
                            <h5 class="text-white font-outfit fs-6 mb-2"><?php echo htmlspecialchars($scheme['title']); ?></h5>
                            <p class="text-muted small mb-3 text-truncate-3" style="font-size: 0.85rem; line-height: 1.5;">
                                <?php echo htmlspecialchars($scheme['description']); ?>
                            </p>
                        </div>
                        
                        <div class="border-top border-secondary pt-3 mt-2">
                            <div class="mb-3">
                                <span class="d-block small text-muted font-outfit text-uppercase mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em;">Eligibility Rules</span>
                                <div class="row g-1 text-muted small" style="font-size: 0.8rem;">
                                    <div class="col-6">
                                        <i class="bi bi-calendar-event me-1"></i>Age: <?php echo ($scheme['min_age'] || $scheme['max_age']) ? "{$scheme['min_age']}-{$scheme['max_age']} yrs" : "Any"; ?>
                                    </div>
                                    <div class="col-6 text-truncate">
                                        <i class="bi bi-wallet2 me-1"></i>Max Inc: <?php echo $scheme['max_income'] < 9000000 ? '₹' . number_format($scheme['max_income']) : "No Limit"; ?>
                                    </div>
                                    <div class="col-6 text-truncate">
                                        <i class="bi bi-briefcase me-1"></i>Job: <?php echo htmlspecialchars($scheme['eligible_occupations'] ?: 'All'); ?>
                                    </div>
                                    <div class="col-6">
                                        <i class="bi bi-gender-ambiguous me-1"></i>Gender: <?php echo htmlspecialchars($scheme['eligible_genders']); ?>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="<?php echo htmlspecialchars($scheme['link']); ?>" target="_blank" class="btn btn-outline-info btn-sm w-100 rounded-pill py-1">
                                    Official Portal <i class="bi bi-box-arrow-up-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php
require_once __DIR__ . '/footer.php';
?>
