# GovMind AI – Autonomous Government Opportunity Intelligence Platform

GovMind AI is a production-ready, multi-agent government opportunity discovery platform designed to help citizens (students, farmers, job seekers, entrepreneurs, and senior citizens) conversationalize welfare schemes, scholarships, and grants search.

This project was built for the **Kaggle AI Agents Hackathon** using **PHP, MySQL, Bootstrap 5, Gemini API, and Antigravity 2.0 / Google ADK concepts**.

---

## 🚀 Key Features

*   **Citizen Profiling Agent**: Conversationally interviews users to build a dynamic structured profile (age, income, location, occupation, gender).
*   **Scheme Discovery & Eligibility Engine**: Automatically searches databases and matches profile parameters against scheme constraints (e.g., maximum income limits, age bounds).
*   **Interactive Chat Dashboard**: Dynamic sidebar updates real-time profile progress indicators and score vectors as the citizen chats with the assistant.
*   **Aesthetic Dark Mode UI**: A premium dark theme dashboard featuring glassmorphic panels and responsive layouts.
*   **Dual Mode Connectivity**: Operates in **Mock Agent Mode** offline (local regex rule extraction) and seamlessly upgrades to **Live AI Agent Mode** once a Gemini API Key is supplied.

---

## 📂 Project Structure

```
govmind-ai-platform/
├── .agents/                    # Antigravity 2.0 Agent Configs & Skills
│   └── skills/
│       ├── citizen-profile-analysis/
│       ├── scheme-search/
│       ├── eligibility-check/
│       └── recommendation-engine/
├── config/
│   └── db.php                  # Database connection module
├── database/
│   └── schema.sql              # MySQL definitions & mock seeds
├── public/
│   ├── index.php               # Landing Page & Dynamic Assistant Chat
│   ├── dashboard.php           # User Profile editing & Opportunity scoreboards
│   ├── schemes.php             # Browse & search welfare catalog
│   ├── api/
│   │   └── chat.php            # Backend agent orchestrator & Gemini API bridge
│   └── assets/
│       ├── css/
│       │   └── custom.css      # Glassmorphic stylesheet
│       └── js/
│           └── main.js         # Interactive AJAX client script
└── README.md
```

---

## 🛠️ Installation & Setup

### Prerequisite
Ensure you have PHP 8.x and MySQL (e.g., via XAMPP, WampServer, or direct installs) running on your system.

### Step 1: Database Setup
1. Create a MySQL database named `govmind_ai`.
2. Import the schema script located at `database/schema.sql`.
3. If necessary, configure your database credentials in `config/db.php`.

### Step 2: Launch the Server
Open a terminal in the `public/` directory and spin up a local PHP server:
```bash
php -S localhost:8000
```

### Step 3: Run the Application
1. Visit `http://localhost:8000` in your web browser.
2. Click the **Gemini API (Mock Mode)** badge in the navigation bar.
3. Enter your **Google Gemini API Key** and hit Save to unlock real-time LLM-powered profiling and recommendation.

---

## 🏆 Hackathon Details
*   **Agent framework**: Multi-agent orchestration simulating profile extraction, search query formatting, and boundary validation in a synchronous PHP/JS framework.
*   **Observability**: Shows real-time agent output extraction directly to the user dashboard.
