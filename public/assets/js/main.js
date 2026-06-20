// public/assets/js/main.js - Client side handler for agent interactions and UI updates

document.addEventListener("DOMContentLoaded", () => {
    const chatForm = document.getElementById("chatForm");
    const chatInput = document.getElementById("chatInput");
    const chatHistory = document.getElementById("chatHistory");
    const sendBtn = document.getElementById("sendBtn");
    
    // Profile Fields DOM elements
    const profOccupation = document.getElementById("prof-occupation");
    const profAge = document.getElementById("prof-age");
    const profState = document.getElementById("prof-state");
    const profCategory = document.getElementById("prof-category");
    const profIncome = document.getElementById("prof-income");
    const profGender = document.getElementById("prof-gender");
    const profileCompletionText = document.getElementById("profileCompletionText");
    const profileCompletionBar = document.getElementById("profileCompletionBar");
    
    // Recommendations Container
    const matchingSchemesContainer = document.getElementById("matchingSchemesContainer");

    // Initialize list of schemes on load
    fetchInitialMatches();

    if (chatForm) {
        chatForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            const messageText = chatInput.value.trim();
            if (!messageText) return;

            // Clear input and block submit
            chatInput.value = "";
            chatInput.disabled = true;
            sendBtn.disabled = true;

            // Render User Bubble
            appendMessage(messageText, "user");
            scrollToBottom();

            // Render Agent Loading bubble
            const loadingBubble = appendMessage("<span class='spinner-grow spinner-grow-sm text-info me-2'></span> GovMind agents are evaluating...", "agent", true);
            scrollToBottom();

            try {
                // Post to PHP chat API
                const response = await fetch("api/chat.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({ message: messageText })
                });

                const data = await response.json();
                
                // Remove loading bubble
                loadingBubble.remove();

                if (data.error) {
                    appendMessage("Error: " + data.error, "agent");
                } else {
                    // Render Agent Message
                    appendMessage(data.response, "agent");
                    
                    // Update Profile Panel
                    updateProfilePanel(data.profile);
                    
                    // Update Schemes matches list
                    updateMatchingSchemes(data.recommendations);
                }
            } catch (err) {
                loadingBubble.remove();
                appendMessage("Failed to connect to the GovMind agent dispatcher. Please make sure the server is running.", "agent");
            } finally {
                chatInput.disabled = false;
                sendBtn.disabled = false;
                chatInput.focus();
                scrollToBottom();
            }
        });
    }

    // Append Message to History list
    function appendMessage(content, sender, isRawHtml = false) {
        const bubble = document.createElement("div");
        bubble.classList.add("message-bubble");
        bubble.classList.add(sender === "user" ? "message-user" : "message-agent");
        
        if (isRawHtml) {
            bubble.innerHTML = content;
        } else {
            // Simple markdown formatter helper for **bold** text
            const formatted = content
                .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                .replace(/\*(.*?)\*/g, '<em>$1</em>')
                .replace(/\n/g, '<br>');
            bubble.innerHTML = formatted;
        }
        
        chatHistory.appendChild(bubble);
        return bubble;
    }

    // Scroll chat history to bottom
    function scrollToBottom() {
        chatHistory.scrollTop = chatHistory.scrollHeight;
    }

    // Fetch initial recommendations based on pre-seeded profile
    async function fetchInitialMatches() {
        try {
            const response = await fetch("api/chat.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({ message: "fetch_initial" })
            });
            const data = await response.json();
            if (data.profile) {
                updateProfilePanel(data.profile);
            }
            if (data.recommendations) {
                updateMatchingSchemes(data.recommendations);
            }
        } catch (e) {
            console.error("Failed to load initial matches:", e);
        }
    }

    // Update Profile Panel UI
    function updateProfilePanel(profile) {
        if (!profile) return;
        
        profOccupation.textContent = profile.occupation || "Not Specified";
        profAge.textContent = profile.age ? profile.age + " yrs" : "Not Specified";
        profState.textContent = profile.state || "Not Specified";
        profCategory.textContent = profile.category || "Not Specified";
        profGender.textContent = profile.gender || "Not Specified";
        
        if (profile.annual_income !== null && profile.annual_income !== undefined) {
            profIncome.textContent = "₹" + Number(profile.annual_income).toLocaleString('en-IN');
        } else {
            profIncome.textContent = "Not Specified";
        }

        // Calculate completeness
        let filled = 0;
        const fields = ['age', 'state', 'category', 'annual_income', 'occupation', 'gender'];
        fields.forEach(field => {
            if (profile[field] !== null && profile[field] !== '') {
                filled++;
            }
        });
        const completion = Math.round((filled / fields.length) * 100);
        profileCompletionText.textContent = completion + "%";
        profileCompletionBar.style.width = completion + "%";
    }

    // Update Matching Schemes cards
    function updateMatchingSchemes(recommendations) {
        if (!matchingSchemesContainer) return;
        matchingSchemesContainer.innerHTML = "";

        if (!recommendations || recommendations.length === 0) {
            matchingSchemesContainer.innerHTML = `
                <div class="text-center py-4 text-muted small">
                    <i class="bi-info-circle me-1"></i> No matching schemes qualify. Try updating your profile attributes.
                </div>
            `;
            return;
        }

        recommendations.forEach(rec => {
            let badgeClass = "badge-match-low";
            if (rec.match_score >= 90) {
                badgeClass = "badge-match-high";
            } else if (rec.match_score >= 60) {
                badgeClass = "badge-match-medium";
            }

            const item = document.createElement("div");
            item.className = "p-3 border rounded border-secondary bg-dark bg-opacity-25";
            item.innerHTML = `
                <div class="d-flex justify-content-between align-items-start mb-1">
                    <h6 class="mb-0 text-white font-outfit text-truncate" style="max-width: 70%;" title="${rec.title}">${rec.title}</h6>
                    <span class="badge ${badgeClass} rounded-pill">${rec.match_score}% Match</span>
                </div>
                <div class="small text-muted mb-2 text-truncate-2">${rec.description}</div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-info small fs-8"><i class="bi bi-tag-fill me-1"></i>${rec.category}</span>
                    <a href="${rec.link}" target="_blank" class="btn btn-outline-info btn-sm px-2 py-0 fs-8 rounded-pill">
                        Details <i class="bi bi-box-arrow-up-right ms-1"></i>
                    </a>
                </div>
            `;
            matchingSchemesContainer.appendChild(item);
        });
    }
});
