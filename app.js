// GovMind AI — Application Logic

// 1. Initial State
const state = {
    currentView: 'dashboard',
    userProfile: {
        name: "Mohammad S.",
        age: 22,
        state: "Karnataka",
        income: 250000,
        education: "Engineering",
        id: "GMX-2025-7890"
    },
    documents: {
        aadhaar: { name: "Aadhaar Card", verified: true, icon: "🪪" },
        pan: { name: "PAN Card", verified: true, icon: "💳" },
        income: { name: "Income Certificate", verified: true, icon: "📄" },
        marks: { name: "Marks Cards / Certificates", verified: true, icon: "🎓" },
        passbook: { name: "Bank Passbook / Statement", verified: false, icon: "📖" }
    },
    whatsappAlerts: false,
    activeSimulation: false
};

// 2. Mock Databases
const schemesDatabase = [
    {
        id: 'pm-internship',
        title: 'PM Yuva Internship Scheme',
        dept: 'Ministry of Corporate Affairs',
        benefit: '₹60,000 / Batch + ₹6k Assistance',
        monthlyStipend: '₹5,000/month stipend',
        matchScore: 95,
        deadline: 'Closing in 12 days',
        type: 'Internship',
        requiredDoc: 'passbook',
        description: 'A national flagship initiative to provide internship opportunities in top 500 companies for 12 months, boosting youth employability.',
        eligibility: [
            'Age: 21 to 24 years',
            'Education: Undergraduates / Graduate / Diploma holders (BE, BTech, BSc, BCom, etc.)',
            'Income: Family income must be under ₹8 Lakh per annum',
            'Not in full-time employment currently'
        ],
        documents: ['Aadhaar Card', 'Academic Certificates', 'Bank Account Details (Passbook)']
    },
    {
        id: 'aicte-scholarship',
        title: 'AICTE Postgraduate Scholarship',
        dept: 'All India Council for Technical Education',
        benefit: '₹148,800 / Year',
        monthlyStipend: '₹12,400/month scholarship',
        matchScore: 92,
        deadline: 'Closing in 28 days',
        type: 'Scholarship',
        requiredDoc: 'marks',
        description: 'Scholarship awarded to GATE qualified students admitted to M.E./M.Tech/M.Arch courses in AICTE approved institutions.',
        eligibility: [
            'Education: BE/BTech graduate with valid GATE score',
            'Enrolled in full-time ME / MTech program',
            'Must maintain 75% attendance throughout the course'
        ],
        documents: ['GATE Score Card', 'BE/BTech Degree Marks Card', 'Bank Passbook']
    },
    {
        id: 'kar-post-matric',
        title: 'Karnataka State Post-Matric Scholarship',
        dept: 'Department of Social Welfare, Govt of Karnataka',
        benefit: '₹18,000 + Tuition Fee Waiver',
        monthlyStipend: 'Varies by college fees',
        matchScore: 96,
        deadline: 'Closing in 8 days',
        type: 'Scholarship',
        requiredDoc: 'income',
        description: 'Financial assistance for backward classes and EWS students studying post-matric courses in Karnataka.',
        eligibility: [
            'Domicile: Karnataka Resident',
            'Education: Pursuing post-matric courses (UG, PG, Engineering, Medical)',
            'Income: Family income under ₹2.5 Lakh per annum (EWS)'
        ],
        documents: ['Domicile Certificate', 'Income Certificate', 'Aadhaar Card', 'Admission Letter']
    },
    {
        id: 'skill-india-bootcamp',
        title: 'Skill India Machine Learning Bootcamp',
        dept: 'NASSCOM / National Skill Development Corporation',
        benefit: 'Free Certification + Placement Link',
        monthlyStipend: 'Non-monetary skill development',
        matchScore: 88,
        deadline: 'Closing in 18 days',
        type: 'Training',
        requiredDoc: 'aadhaar',
        description: 'A 6-month specialized coding boot camp covering advanced analytics, machine learning algorithms, and deep learning neural networks.',
        eligibility: [
            'Education: Enrolled in or graduated from Technical Degrees (B.E., B.Sc, BCA, MCA)',
            'Basic Python programming proficiency',
            'Open nationwide'
        ],
        documents: ['Aadhaar Card', 'Student ID / Transcript']
    },
    {
        id: 'startup-grant',
        title: 'Startup Karnataka Idea2PoC Grant',
        dept: 'IT, BT and ST Department, Govt of Karnataka',
        benefit: 'Up to ₹25 Lakh Funding',
        monthlyStipend: 'Milestone-based funding',
        matchScore: 82,
        deadline: 'Closing in 45 days',
        type: 'Grant',
        requiredDoc: 'pan',
        description: 'Funding assistance for early-stage tech start-ups and student-led prototypes in Karnataka to develop proof-of-concept models.',
        eligibility: [
            'Domicile: Karnataka-based team or student founders',
            'Innovative product prototype in IT, AI, Biotech, CleanTech',
            'Must be registered as a startup entity (assistance provided)'
        ],
        documents: ['PAN Card', 'Pitch Deck / Prototype PDF', 'Aadhaar of Founders']
    }
];

const missedSchemesDatabase = [
    {
        id: 'aicte-2023',
        title: 'AICTE PG Tuition Assistance',
        year: '2023',
        dept: 'AICTE Central',
        reason: 'Missed Deadline',
        value: 20000
    },
    {
        id: 'skill-2024',
        title: 'Skill India AI Foundations Training',
        year: '2024',
        dept: 'NSDC',
        reason: 'Lack of Awareness',
        value: 15000
    },
    {
        id: 'pm-internship-2025',
        title: 'PM Internship Program (Batch 1)',
        year: '2025',
        dept: 'Ministry of Corporate Affairs',
        reason: 'Documentation Delay',
        value: 60000
    }
];

// Agent monitoring logs mock data
const agentLogsMock = [
    { text: "Scheme Intelligence Agent: Scanning 128 central and state portals...", type: "info" },
    { text: "Change Detection: 1 new update detected on Karnataka NSP portal.", type: "success" },
    { text: "OCR Engine: Extracting rules from scheme circular PDF: NSP-2026-v4.pdf", type: "info" },
    { text: "LLM Extraction Layer: Structured eligibility criteria for Post-Matric Karnataka Scheme.", type: "info" },
    { text: "Eligibility Reasoning Agent: Verifying GMX-2025-7890 matching coordinates...", type: "info" },
    { text: "Match Result: 96% compatibility score achieved for Post-Matric Karnataka Scholarship.", type: "success" },
    { text: "Scheme Intelligence Agent: Syncing new PM Internship Batch guidelines...", type: "info" },
    { text: "Opportunity Discovery Agent: Scanned profile vs 1,024 active schemes. 12 matches found.", type: "success" }
];

const chatSimResponses = {
    'karnataka': `
        <strong>Karnataka State Post-Matric Scholarship Details:</strong><br>
        Based on your profile, you are an **excellent match (96%)** for this scheme.<br><br>
        *   **Department:** Dept of Social Welfare, Govt of Karnataka
        *   **Financial Benefits:** Full tuition waiver + ₹18,000/year maintenance allowance.
        *   **Eligibility Check:** You satisfy the 22-year age criteria, Karnataka state residency, and your family income is within the ₹2.5 Lakh EWS limit.
        *   **Documents Needed:** Domicile Certificate, Income Certificate, Aadhaar, and College ID. All of these are already verified in your Digital Twin!
        <br><br>
        Would you like me to pre-fill the application using your verified twin identity?
    `,
    'pm internship': `
        <strong>PM Yuva Internship Scheme:</strong><br>
        You qualify with a **95% Match Score**!<br><br>
        *   **Monthly Stipend:** ₹5,000/month direct bank transfer.
        *   **Partner Corporates:** Top 500 Indian companies including Tata, Reliance, and Infosys.
        *   **Status Check:** Your profile details (Age 22, Final Year Engineering) are 100% matched.
        *   **Action Required:** Your Digital Twin shows **Bank Passbook** is missing. You need to upload this document to activate direct stipend payout transfers.
        <br><br>
        <em>Tip: Drag and drop your Passbook PDF right into this chat to verify it instantly.</em>
    `,
    'document': `
        <strong>GovMind Document Verification Status:</strong><br>
        Our AI Document Intelligence Agent has verified **4 out of 5** essential files:<br><br>
        1.  ✅ **Aadhaar Card** (Identity verified)
        2.  ✅ **PAN Card** (Tax verification passed)
        3.  ✅ **Income Certificate** (Verified ₹2.5 Lakh EWS status)
        4.  ✅ **Marks Cards** (Engineering course status validated)
        5.  ❌ **Bank Passbook** (Missing - required for financial payouts)
        <br><br>
        You can upload your Bank Passbook in the **Citizen Digital Twin** section or send it here in chat to achieve a **100% Readiness Score**.
    `,
    'default': `
        I've scanned the active database for you. You have **12 matching schemes** with **₹1.20 Lakh in potential benefits**.<br><br>
        The top recommended opportunities are:<br>
        1.  **Karnataka Post-Matric Scholarship** (96% Match, closing in 8 days)<br>
        2.  **PM Yuva Internship Scheme** (95% Match, closing in 12 days)<br>
        3.  **AICTE Postgraduate Scholarship** (92% Match)<br><br>
        What specific details or eligibility requirements would you like to discuss?
    `
};

// 3. Application Lifecycle Setup
document.addEventListener("DOMContentLoaded", () => {
    setupNavigation();
    setupNotificationBell();
    renderSchemes();
    renderAgentLogs();
    renderDocuments();
    renderMissedSchemes();
    updateReadinessScore();
    startActivityFeedSimulator();
});

// Navigation logic
function setupNavigation() {
    const navItems = document.querySelectorAll(".nav-item");
    navItems.forEach(item => {
        item.addEventListener("click", () => {
            const targetView = item.getAttribute("data-view");
            switchView(targetView);
        });
    });
}

function switchView(viewId) {
    // Hide all view panes
    document.querySelectorAll(".view-pane").forEach(pane => {
        pane.classList.remove("active");
    });
    
    // Deactivate all navigation items
    document.querySelectorAll(".nav-item").forEach(item => {
        item.classList.remove("active");
    });

    // Show selected pane and navigation
    const targetPane = document.getElementById(`view-${viewId}`);
    const targetNav = document.querySelector(`[data-view="${viewId}"]`);
    
    if (targetPane && targetNav) {
        targetPane.classList.add("active");
        targetNav.classList.add("active");
        state.currentView = viewId;
        
        // Scroll to top of viewport
        document.querySelector(".view-viewport").scrollTop = 0;
    }
}

// Notification Dropdown logic
function setupNotificationBell() {
    const bell = document.getElementById("notification-bell");
    const dropdown = document.getElementById("notifications-dropdown");

    bell.addEventListener("click", (e) => {
        e.stopPropagation();
        dropdown.classList.toggle("active");
    });

    document.addEventListener("click", () => {
        dropdown.classList.remove("active");
    });

    dropdown.addEventListener("click", (e) => {
        e.stopPropagation();
    });

    const clearBtn = document.querySelector(".mark-all-read-btn");
    clearBtn.addEventListener("click", () => {
        document.querySelector(".notification-list").innerHTML = `
            <div class="notification-item" style="justify-content: center; padding: 24px; color: var(--text-muted);">
                No notifications
            </div>
        `;
        document.querySelector(".bell-badge").style.display = "none";
    });
}

// 4. Render Functions

// Render matching schemes
function renderSchemes() {
    const container = document.getElementById("dashboard-schemes-list");
    if (!container) return;

    container.innerHTML = "";

    schemesDatabase.forEach(scheme => {
        // Check if user is eligible based on simulation
        if (state.activeSimulation) {
            // Apply simulation filters
            const simIncome = state.userProfile.income;
            const simState = state.userProfile.state;
            const simEd = state.userProfile.education;

            // Simple filter out logic
            if (scheme.id === 'kar-post-matric' && simState !== 'Karnataka') return;
            if (scheme.id === 'kar-post-matric' && simIncome > 300000) return;
            if (scheme.id === 'pm-internship' && simIncome > 800000) return;
            if (scheme.id === 'startup-grant' && simState !== 'Karnataka') return;
        }

        const isDocMissing = scheme.requiredDoc && !state.documents[scheme.requiredDoc].verified;
        
        const card = document.createElement("div");
        card.className = "scheme-card";
        
        card.innerHTML = `
            <div class="scheme-details">
                <span class="scheme-title">${scheme.title}</span>
                <span class="scheme-dept">${scheme.dept}</span>
                <div class="scheme-meta-row">
                    <span class="meta-benefit">💰 ${scheme.benefit}</span>
                    <span class="meta-deadline">${scheme.deadline}</span>
                </div>
            </div>
            <div class="scheme-action-col">
                <span class="match-score-badge">${scheme.matchScore}% Match</span>
                ${isDocMissing 
                    ? `<button class="apply-btn details-only-btn" onclick="openSchemeDetails('${scheme.id}')">Upload Required</button>` 
                    : `<button class="apply-btn" onclick="openSchemeDetails('${scheme.id}')">Apply Now</button>`
                }
            </div>
        `;
        container.appendChild(card);
    });

    if (container.children.length === 0) {
        container.innerHTML = `
            <div style="text-align: center; padding: 32px; color: var(--text-muted); font-size: 14px;">
                No matching opportunities found for simulated parameters.
            </div>
        `;
    }
}

// Render document checklist
function renderDocuments() {
    const container = document.getElementById("doc-checklist-container");
    if (!container) return;

    container.innerHTML = "";

    Object.keys(state.documents).forEach(key => {
        const doc = state.documents[key];
        const docItem = document.createElement("div");
        docItem.className = "doc-item";
        
        docItem.innerHTML = `
            <div class="doc-meta">
                <span class="doc-icon">${doc.icon}</span>
                <span class="doc-name">${doc.name}</span>
            </div>
            <div class="doc-status">
                ${doc.verified 
                    ? `<span class="doc-status-badge verified">Verified</span>` 
                    : `<button class="upload-action-btn" onclick="simulateDocUpload('${key}')">Upload file</button>`
                }
            </div>
        `;
        container.appendChild(docItem);
    });
}

// Render historical missed schemes
function renderMissedSchemes() {
    const container = document.getElementById("missed-schemes-container");
    if (!container) return;

    container.innerHTML = "";

    let totalLoss = 0;

    missedSchemesDatabase.forEach(scheme => {
        // Filter out based on simulation
        if (state.activeSimulation) {
            const simIncome = state.userProfile.income;
            if (scheme.id === 'pm-internship-2025' && simIncome > 800000) return;
            if (scheme.id === 'aicte-2023' && simIncome > 250000) return;
        }

        totalLoss += scheme.value;

        const item = document.createElement("div");
        item.className = "missed-item";
        
        item.innerHTML = `
            <div>
                <div class="missed-title-row">
                    <span class="missed-title">${scheme.title}</span>
                    <span class="missed-year">${scheme.year}</span>
                </div>
                <span class="missed-reason">⚠️ Missed due to: <strong>${scheme.reason}</strong></span>
            </div>
            <div class="missed-value">
                <span class="missed-amount">₹${scheme.value.toLocaleString()}</span>
                <span class="missed-value-label">Est. Financial Value</span>
            </div>
        `;
        container.appendChild(item);
    });

    document.getElementById("total-loss-display").innerText = `₹${totalLoss.toLocaleString()}`;
    
    // Update stats card for potential loss
    const statBenefits = document.getElementById("stat-benefits");
    if (statBenefits && !state.activeSimulation) {
        statBenefits.innerText = `₹1.20L+`;
    }
}

// Render activity logs
function renderAgentLogs() {
    const container = document.getElementById("log-container");
    if (!container) return;

    container.innerHTML = "";
    agentLogsMock.forEach(log => {
        addLogToDOM(log.text, log.type);
    });
}

function addLogToDOM(text, type) {
    const container = document.getElementById("log-container");
    if (!container) return;

    const time = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    const logItem = document.createElement("div");
    logItem.className = `log-entry ${type}`;
    logItem.innerHTML = `<span class="log-time">[${time}]</span> ${text}`;
    
    container.appendChild(logItem);
    container.scrollTop = container.scrollHeight;
}

// 5. Interactivity Logic

// Simulate document upload and recalculate
function simulateDocUpload(docKey) {
    if (state.documents[docKey]) {
        addLogToDOM(`Document Intelligence: Scanning uploaded file: bank_passbook_stamp.pdf...`, "info");
        
        setTimeout(() => {
            state.documents[docKey].verified = true;
            renderDocuments();
            updateReadinessScore();
            renderSchemes();
            
            addLogToDOM(`Document Intelligence: Bank Passbook successfully verified. Stipend matching active.`, "success");
            
            // Remove passbook warning
            const warning = document.getElementById("passbook-warning");
            if (warning) warning.style.display = "none";
            
            // Update quick twin card text
            const twinText = document.querySelector(".twin-summary-text");
            if (twinText) {
                twinText.innerHTML = "Your profile verification score is **100%**. All opportunities are fully unlocked for instant application.";
            }

            // Update stats matching schemes count since unlocking the passbook activates PM Internship apply btn
            document.getElementById("stat-matches").innerText = "12";
        }, 1200);
    }
}

// Calculate profile readiness score
function updateReadinessScore() {
    const docs = Object.values(state.documents);
    const verifiedDocs = docs.filter(d => d.verified).length;
    const percentage = Math.round((verifiedDocs / docs.length) * 100);

    // Update digital twin text
    const textEl = document.getElementById("twin-doc-score-text");
    if (textEl) textEl.innerText = `${percentage}% Ready`;

    // Update radial progress rings
    const ring = document.getElementById("twin-readiness-ring");
    const label = document.getElementById("twin-readiness-pct");
    if (ring && label) {
        ring.setAttribute("stroke-dasharray", `${percentage}, 100`);
        label.innerText = `${percentage}%`;
    }
}

// Simulated active logs scrolling
function startActivityFeedSimulator() {
    const logs = [
        "Scheme Monitoring Agent: Scraping Ministry of Corporate Affairs announcements... No changes.",
        "RAG Database: Re-indexing 12 PDF guidelines for Karnataka welfare schemes.",
        "Change Detection Agent: 0 changes detected in Startup India eligibility protocols.",
        "Scheme Monitoring Agent: Monitored NSP portal successfully.",
        "Eligibility Reasoning Agent: Evaluated GMX-2025-7890 profile. Match verified."
    ];

    setInterval(() => {
        if (Math.random() > 0.5) {
            const randomLog = logs[Math.floor(Math.random() * logs.length)];
            addLogToDOM(randomLog, "info");
        }
    }, 8000);
}

// 6. Citizen Copilot Logic
function triggerFileInput() {
    document.getElementById("chat-file-input").click();
}

function handleChatFileUpload(event) {
    const file = event.target.files[0];
    if (!file) return;

    appendMessage(file.name, "user");
    showTypingIndicator();

    setTimeout(() => {
        removeTypingIndicator();
        
        if (file.name.toLowerCase().includes("passbook") || file.name.toLowerCase().includes("bank")) {
            // Document matches missing passbook
            state.documents.passbook.verified = true;
            renderDocuments();
            updateReadinessScore();
            renderSchemes();
            
            appendMessage(`
                🤖 <strong>Document Verified!</strong><br>
                I detected you uploaded a Bank Passbook file. Our AI OCR engine extracted account details:
                <br>• Account: <strong>XXXXX1290</strong>
                <br>• IFSC: <strong>SBIN0004031</strong>
                <br><br>
                Your Digital Twin status is now **100% Verified**. I have unlocked direct stipend transfers for the **PM Yuva Internship Scheme** for you.
            `, "assistant");
        } else {
            appendMessage(`
                🤖 <strong>File Received</strong><br>
                I received the document <em>"${file.name}"</em>. I've stored it in your secure Digital Twin vault, but it doesn't match any missing verification checklists.
            `, "assistant");
        }
    }, 1500);
}

function handleChatKeyPress(event) {
    if (event.key === "Enter") {
        sendUserMessage();
    }
}

function sendUserMessage() {
    const input = document.getElementById("chat-input");
    const text = input.value.trim();
    if (!text) return;

    appendMessage(text, "user");
    input.value = "";

    showTypingIndicator();

    setTimeout(() => {
        removeTypingIndicator();
        
        let reply = chatSimResponses.default;
        const lowercaseText = text.toLowerCase();

        if (lowercaseText.includes("karnataka") || lowercaseText.includes("post-matric") || lowercaseText.includes("scholarship")) {
            reply = chatSimResponses.karnataka;
        } else if (lowercaseText.includes("pm internship") || lowercaseText.includes("internship")) {
            reply = chatSimResponses['pm internship'];
        } else if (lowercaseText.includes("document") || lowercaseText.includes("checklist") || lowercaseText.includes("verify")) {
            reply = chatSimResponses.document;
        }

        appendMessage(reply, "assistant");
    }, 1000);
}

function sendQuickQuery(queryText) {
    const input = document.getElementById("chat-input");
    input.value = queryText;
    sendUserMessage();
}

function appendMessage(text, sender) {
    const viewport = document.getElementById("chat-viewport");
    if (!viewport) return;

    const msg = document.createElement("div");
    msg.className = `message ${sender}`;
    
    msg.innerHTML = `
        <div class="msg-avatar">${sender === 'user' ? '👤' : '🤖'}</div>
        <div class="msg-bubble">${text}</div>
    `;
    
    viewport.appendChild(msg);
    viewport.scrollTop = viewport.scrollHeight;
}

function showTypingIndicator() {
    const viewport = document.getElementById("chat-viewport");
    if (!viewport) return;

    const indicator = document.createElement("div");
    indicator.className = "message assistant typing-indicator-wrapper";
    indicator.id = "chat-typing-indicator";
    
    indicator.innerHTML = `
        <div class="msg-avatar">🤖</div>
        <div class="msg-bubble">
            <div class="typing-indicator">
                <span class="typing-dot"></span>
                <span class="typing-dot"></span>
                <span class="typing-dot"></span>
            </div>
        </div>
    `;
    
    viewport.appendChild(indicator);
    viewport.scrollTop = viewport.scrollHeight;
}

function removeTypingIndicator() {
    const el = document.getElementById("chat-typing-indicator");
    if (el) el.remove();
}

// 7. Opportunity Loss Reconstructor Simulator
function runSimulation() {
    const income = parseInt(document.getElementById("sim-income").value);
    const stateVal = document.getElementById("sim-state").value;
    const ed = document.getElementById("sim-education").value;

    state.userProfile.income = income;
    state.userProfile.state = stateVal;
    state.userProfile.education = ed;
    state.activeSimulation = true;

    // Trigger UI updates
    renderSchemes();
    renderMissedSchemes();

    // Update feedback text
    const feedback = document.getElementById("sim-feedback-bar");
    if (income > 800000) {
        feedback.innerText = "Simulation active: Income exceeds most scheme thresholds.";
        feedback.style.color = "var(--color-rose)";
        document.getElementById("stat-matches").innerText = "1";
        document.getElementById("stat-score").innerHTML = `60<span class="small-text">/100</span>`;
    } else if (income > 300000) {
        feedback.innerText = "Simulation active: Karnataka Post-Matric filtered out.";
        feedback.style.color = "var(--color-gold)";
        document.getElementById("stat-matches").innerText = "3";
        document.getElementById("stat-score").innerHTML = `80<span class="small-text">/100</span>`;
    } else {
        feedback.innerText = "Simulation matches standard EWS criteria.";
        feedback.style.color = "var(--color-indigo)";
        document.getElementById("stat-matches").innerText = "12";
        document.getElementById("stat-score").innerHTML = `92<span class="small-text">/100</span>`;
    }

    addLogToDOM(`Simulator: Recalculated eligibility profiles (Income: ₹${income.toLocaleString()}, State: ${stateVal}, Ed: ${ed})`, "info");
}

function toggleWhatsAppNotification() {
    const el = document.getElementById("whatsapp-notifications");
    state.whatsappAlerts = el.checked;
    
    if (state.whatsappAlerts) {
        addLogToDOM("System Alerts: WhatsApp notifications successfully enabled for +91 XXXXXXX290", "success");
    } else {
        addLogToDOM("System Alerts: WhatsApp notifications disabled.", "warning");
    }
}

// 8. Scheme Modals Detail view
function openSchemeDetails(schemeId) {
    const scheme = schemesDatabase.find(s => s.id === schemeId);
    if (!scheme) return;

    const modal = document.getElementById("scheme-modal");
    const container = document.getElementById("modal-body-content");
    
    if (!modal || !container) return;

    const isDocMissing = scheme.requiredDoc && !state.documents[scheme.requiredDoc].verified;

    container.innerHTML = `
        <div class="modal-scheme-header">
            <h2 class="modal-scheme-title">${scheme.title}</h2>
            <p style="color: var(--text-secondary); font-size: 14px;">${scheme.dept}</p>
        </div>
        
        <div class="modal-section">
            <h4 class="modal-section-title">Estimated Benefit</h4>
            <div class="modal-benefit-badge">${scheme.benefit}</div>
        </div>

        <div class="modal-section">
            <h4 class="modal-section-title">Program Description</h4>
            <p style="font-size: 13.5px; line-height: 1.5; color: var(--text-secondary);">${scheme.description}</p>
        </div>

        <div class="modal-section">
            <h4 class="modal-section-title">Eligibility Criteria</h4>
            <ul class="modal-list">
                ${scheme.eligibility.map(item => `<li class="modal-list-item">${item}</li>`).join('')}
            </ul>
        </div>

        <div class="modal-section">
            <h4 class="modal-section-title">Required Documents</h4>
            <ul class="modal-list">
                ${scheme.documents.map(doc => `<li class="modal-list-item">${doc}</li>`).join('')}
            </ul>
        </div>

        <div class="modal-footer-actions">
            <button class="secondary-btn" onclick="closeModal()">Back to Dashboard</button>
            ${isDocMissing 
                ? `<button class="apply-btn" onclick="switchView('digitaltwin'); closeModal();" style="background-color: var(--color-indigo); color: white;">Verify ${state.documents[scheme.requiredDoc].name}</button>`
                : `<button class="apply-btn" onclick="simulateApplication('${scheme.id}')">Submit Application</button>`
            }
        </div>
    `;

    modal.classList.add("active");
}

function closeModal() {
    const modal = document.getElementById("scheme-modal");
    if (modal) modal.classList.remove("active");
}

function simulateApplication(schemeId) {
    closeModal();
    addLogToDOM(`Applying: Initiating pre-filled application matching for scheme ID: ${schemeId}...`, "info");
    
    setTimeout(() => {
        addLogToDOM(`Applying: eKYC authenticated using Aadhaar ID.`, "info");
    }, 600);

    setTimeout(() => {
        addLogToDOM(`Applying: Documents packaging and digital lock signed.`, "info");
    }, 1200);

    setTimeout(() => {
        addLogToDOM(`Applying: Application successfully submitted. Receipt ID: APP-901-2026.`, "success");
        
        // Remove applied scheme from dashboard database to simulate progression
        const index = schemesDatabase.findIndex(s => s.id === schemeId);
        if (index > -1) {
            schemesDatabase.splice(index, 1);
            renderSchemes();
            
            // Decrement remaining match count
            const countEl = document.getElementById("stat-matches");
            if (countEl) {
                const cur = parseInt(countEl.innerText);
                countEl.innerText = (cur - 1).toString();
            }
        }
    }, 2000);
}
