<?php
// public/api/chat.php - Multi-agent coordinator and Gemini API integration
header('Content-Type: application/json');
session_start();

require_once __DIR__ . '/../../config/db.php';

// Retrieve API key from environment, session, or config fallback
$gemini_api_key = getenv('GEMINI_API_KEY');
if (!$gemini_api_key && isset($_SESSION['gemini_api_key'])) {
    $gemini_api_key = $_SESSION['gemini_api_key'];
}
// Default sandbox fallback API key or prompt warning
$has_api_key = !empty($gemini_api_key) && $gemini_api_key !== 'YOUR_API_KEY_HERE';

// Hardcoded test user ID for prototype demonstration
$user_id = 1;

// Get input request
$input = json_decode(file_get_contents('php://input'), true);
$message = isset($input['message']) ? trim($input['message']) : '';

if (empty($message)) {
    echo json_encode(['error' => 'Empty message received.']);
    exit;
}

$db = getDBConnection();

// Fetch current user profile
$profile = null;
if ($db) {
    $stmt = $db->prepare("SELECT * FROM citizen_profiles WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $profile = $stmt->fetch();
}

if (!$profile) {
    // Session-based fallback for offline or uninitialized database state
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

// ----------------------------------------------------
// Agent 1: Citizen Profile Agent (Profile Extraction)
// ----------------------------------------------------
$extracted_profile = [];
if ($has_api_key) {
    $profile_extraction_prompt = "You are the User Profiling Agent for GovMind AI.
Analyze the user's latest message and extract details to update their demographic profile.
User's message: \"$message\"
Current profile context: " . json_encode($profile) . "

Return a valid JSON block containing ONLY the fields that can be updated or verified:
{
  \"age\": <integer or null>,
  \"state\": <string state name or null>,
  \"category\": <General|OBC|SC|ST or null>,
  \"annual_income\": <numeric INR amount or null>,
  \"occupation\": <Student|Farmer|Entrepreneur|Unemployed|Senior Citizen|Business Owner or null>,
  \"gender\": <Male|Female|Other or null>
}
Only extract parameters explicitly mentioned or strongly implied. Do not guess. Return empty or null for unmentioned parameters.";

    $ai_extraction_response = callGeminiAPI($gemini_api_key, $profile_extraction_prompt);
    
    // Parse JSON from response
    if ($ai_extraction_response) {
        // Strip markdown code block wrappers if present
        $clean_json = preg_replace('/```json|```/', '', $ai_extraction_response);
        $parsed = json_decode(trim($clean_json), true);
        if (is_array($parsed)) {
            $extracted_profile = $parsed;
        }
    }
} else {
    // Offline / Mock Extraction via Simple Regex matching (Hackathon fallback)
    if (preg_match('/(\d+)\s*years?\s*old|age\s*(\d+)/i', $message, $matches)) {
        $extracted_profile['age'] = (int)($matches[1] ?: $matches[2]);
    }
    if (preg_match('/student/i', $message)) {
        $extracted_profile['occupation'] = 'Student';
    } elseif (preg_match('/farmer/i', $message)) {
        $extracted_profile['occupation'] = 'Farmer';
    } elseif (preg_match('/business|shop|entrepreneur/i', $message)) {
        $extracted_profile['occupation'] = 'Business Owner';
    } elseif (preg_match('/senior|retired|pension/i', $message)) {
        $extracted_profile['occupation'] = 'Senior Citizen';
    }
    
    if (preg_match('/(male|female)/i', $message, $matches)) {
        $extracted_profile['gender'] = ucfirst(strtolower($matches[1]));
    }
    if (preg_match('/(sc|st|obc|general)/i', $message, $matches)) {
        $extracted_profile['category'] = strtoupper($matches[1]);
    }
    if (preg_match('/(\d+)\s*(lakh|l|thousand|k|thousand)/i', $message, $matches)) {
        $num = (float)$matches[1];
        if (stripos($matches[2], 'l') === 0) {
            $extracted_profile['annual_income'] = $num * 100000;
        } else {
            $extracted_profile['annual_income'] = $num * 1000;
        }
    }
}

// Merge extracted details with existing profile
foreach ($extracted_profile as $key => $val) {
    if ($val !== null) {
        $profile[$key] = $val;
    }
}

// Update DB or Session profile cache
if ($db) {
    $stmt = $db->prepare("UPDATE citizen_profiles SET age = ?, state = ?, category = ?, annual_income = ?, occupation = ?, gender = ? WHERE user_id = ?");
    $stmt->execute([
        $profile['age'],
        $profile['state'],
        $profile['category'],
        $profile['annual_income'],
        $profile['occupation'],
        $profile['gender'],
        $user_id
    ]);
} else {
    $_SESSION['mock_profile'] = $profile;
}

// ----------------------------------------------------
// Agent 2: Scheme Discovery & Agent 3: Eligibility Checks
// ----------------------------------------------------
$schemes = [];
if ($db) {
    // Load all schemes to perform search & checks
    $stmt = $db->query("SELECT * FROM government_schemes");
    $schemes = $stmt->fetchAll();
} else {
    // In-memory mock database for offline fallback demo
    $schemes = [
        [
            'id' => 1, 'title' => 'Prime Minister Scholarship Scheme (PMSS)',
            'description' => 'Financial scholarship to support professional and technical degree education.',
            'category' => 'Student', 'benefit_details' => 'Scholarship of ₹3,000 per month for girls.',
            'link' => '#', 'min_age' => 17, 'max_age' => 25, 'max_income' => 600000.00,
            'eligible_occupations' => 'Student', 'eligible_genders' => 'All'
        ],
        [
            'id' => 3, 'title' => 'PM-KISAN',
            'description' => 'Direct assured income support of ₹6,000 per year for landholding farmers.',
            'category' => 'Farmer', 'benefit_details' => '₹6,000 per year paid in three equal installments.',
            'link' => '#', 'min_age' => 18, 'max_age' => 100, 'max_income' => 9999999.00,
            'eligible_occupations' => 'Farmer', 'eligible_genders' => 'All'
        ],
        [
            'id' => 6, 'title' => 'Stand-Up India Scheme',
            'description' => 'Promotes entrepreneurship among women and SC/ST communities.',
            'category' => 'Women Entrepreneur', 'benefit_details' => 'Bank loans between ₹10 lakh and ₹1 crore.',
            'link' => '#', 'min_age' => 18, 'max_age' => 70, 'max_income' => 9999999.00,
            'eligible_occupations' => 'Entrepreneur,Business Owner', 'eligible_genders' => 'Female'
        ],
        [
            'id' => 8, 'title' => 'Pradhan Mantri Vaya Vandana Yojana (PMVVY)',
            'description' => 'Pension scheme for senior citizens.',
            'category' => 'Senior Citizen', 'benefit_details' => 'Assured interest rate return of 7.4% per annum.',
            'link' => '#', 'min_age' => 60, 'max_age' => 120, 'max_income' => 9999999.00,
            'eligible_occupations' => 'Senior Citizen', 'eligible_genders' => 'All'
        ]
    ];
}

// ----------------------------------------------------
// Agent 4: Recommendation Agent (Evaluation & Reranking)
// ----------------------------------------------------
$recommendations = [];
foreach ($schemes as $scheme) {
    $eligible = true;
    $fail_reasons = [];

    // Age Check
    if ($profile['age'] !== null) {
        if ($scheme['min_age'] !== null && $profile['age'] < $scheme['min_age']) {
            $eligible = false;
            $fail_reasons[] = "Minimum age required is " . $scheme['min_age'] . " (your age: " . $profile['age'] . ").";
        }
        if ($scheme['max_age'] !== null && $profile['age'] > $scheme['max_age']) {
            $eligible = false;
            $fail_reasons[] = "Maximum age allowed is " . $scheme['max_age'] . " (your age: " . $profile['age'] . ").";
        }
    }

    // Income Check
    if ($profile['annual_income'] !== null && $scheme['max_income'] !== null) {
        if ($profile['annual_income'] > $scheme['max_income']) {
            $eligible = false;
            $fail_reasons[] = "Maximum household income limit is ₹" . number_format($scheme['max_income']) . ".";
        }
    }

    // Gender Check
    if ($profile['gender'] !== null && $scheme['eligible_genders'] !== 'All') {
        if (strcasecmp($profile['gender'], $scheme['eligible_genders']) !== 0) {
            $eligible = false;
            $fail_reasons[] = "Eligible only for " . $scheme['eligible_genders'] . " applicants.";
        }
    }

    // Occupation Check
    if ($profile['occupation'] !== null && !empty($scheme['eligible_occupations'])) {
        $allowed_occupations = array_map('trim', explode(',', strtolower($scheme['eligible_occupations'])));
        $user_occ = strtolower($profile['occupation']);
        
        // Match occupations roughly
        $occ_matched = false;
        foreach ($allowed_occupations as $allowed) {
            if (strpos($user_occ, $allowed) !== false || strpos($allowed, $user_occ) !== false) {
                $occ_matched = true;
                break;
            }
        }
        if (!$occ_matched) {
            $eligible = false;
            $fail_reasons[] = "Targeted towards " . $scheme['eligible_occupations'] . " (your occupation: " . $profile['occupation'] . ").";
        }
    }

    // Calculate score
    $score = 0;
    $rationale = "";
    if ($eligible) {
        $score = 100;
        // Boost score if occupation matches exactly
        if ($profile['occupation'] && strcasecmp($profile['occupation'], $scheme['category']) === 0) {
            $score = 100;
            $rationale = "Excellent match for a " . $profile['occupation'] . ". You meet all requirements.";
        } else {
            $score = 85;
            $rationale = "Eligible! Meets criteria constraints.";
        }
    } else {
        $score = 0;
        $rationale = "Ineligible: " . implode(" ", $fail_reasons);
    }

    // Filter to only display eligible recommendations or borderline fits (score > 0)
    if ($score > 0) {
        $recommendations[] = [
            'scheme_id' => $scheme['id'],
            'title' => $scheme['title'],
            'description' => $scheme['description'],
            'category' => $scheme['category'],
            'benefit_details' => $scheme['benefit_details'],
            'link' => $scheme['link'],
            'match_score' => $score,
            'match_rationale' => $rationale
        ];
    }
}

// Sort recommendations by score descending
usort($recommendations, function ($a, $b) {
    return $b['match_score'] <=> $a['match_score'];
});

// Cache recommendations in DB
if ($db) {
    // Clear old recommendations
    $stmt = $db->prepare("DELETE FROM recommendations WHERE user_id = ?");
    $stmt->execute([$user_id]);
    
    // Save top recommendations
    $stmt = $db->prepare("INSERT INTO recommendations (user_id, scheme_id, match_score, match_rationale) VALUES (?, ?, ?, ?)");
    foreach ($recommendations as $rec) {
        $stmt->execute([$user_id, $rec['scheme_id'], $rec['match_score'], $rec['match_rationale']]);
    }
}

// ----------------------------------------------------
// Agent 5: Conversational Router Agent (Final Response)
// ----------------------------------------------------
$ai_chat_response = "";
if ($has_api_key) {
    $recommended_titles = array_column($recommendations, 'title');
    $recommendations_summary = empty($recommended_titles) ? "None matched yet" : implode(', ', $recommended_titles);
    
    $conversational_prompt = "You are the GovMind AI Virtual Assistant, a friendly and empathetic guide helping citizens find government programs.
User's message: \"$message\"
User's Profile: " . json_encode($profile) . "
Eligible Schemes Discovered: $recommendations_summary

Formulate a warm, helpful, and concise response. 
1. Acknowledge what the user said.
2. Highlight the eligible schemes they qualify for (mentioning the benefit details).
3. If profile attributes (like annual_income, category, state, age) are missing or incomplete, politely ask them to share them so you can check eligibility more precisely.
4. Keep the reply friendly, structured, and under 150 words.";

    $ai_chat_response = callGeminiAPI($gemini_api_key, $conversational_prompt);
} else {
    // Offline Mock Responses
    if (empty($recommendations)) {
        $ai_chat_response = "Hello! Based on the details provided, I couldn't find matching schemes yet. Could you tell me more about your age, location, category (General, OBC, SC, ST), or annual income? This will help me narrow down schemes for you!";
    } else {
        $top_rec = $recommendations[0];
        $ai_chat_response = "Great news! I have evaluated your profile and found schemes you qualify for. You qualify for the **" . $top_rec['title'] . "**, which offers: " . $top_rec['benefit_details'] . ". You can check the dashboard to view the full details!";
    }
}

// Output final structured JSON response
echo json_encode([
    'response' => $ai_chat_response,
    'profile' => $profile,
    'recommendations' => $recommendations,
    'extracted' => $extracted_profile
]);

// Helper function to call Google Gemini API (generateContent)
function callGeminiAPI($api_key, $prompt) {
    $url = "https://generativetool.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . urlencode($api_key);
    
    $data = [
        "contents" => [
            [
                "parts" => [
                    ["text" => $prompt]
                ]
            ]
        ]
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
    ]);
    
    // SSL validation bypass for simple local environments if needed (normally keep enabled)
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);

    if ($err) {
        return null;
    }

    $json = json_decode($response, true);
    if (isset($json['candidates'][0]['content']['parts'][0]['text'])) {
        return $json['candidates'][0]['content']['parts'][0]['text'];
    }

    return null;
}
