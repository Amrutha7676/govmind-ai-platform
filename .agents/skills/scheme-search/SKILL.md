---
name: scheme-search
description: Search the database for matching welfare schemes, scholarships, and grants based on key categories, occupations, or text keywords.
---

# Scheme Search Skill

This skill allows the agent to formulate search queries to identify relevant government schemes from the database using user interest keywords.

## Instructions
1.  **Extract Search Criteria**: Extract the target search terms from the citizen's query. Look for:
    *   Target benefits (e.g., "scholarship", "crop insurance", "business loan").
    *   User category/occupation (e.g., "Farmer", "Student", "Women Entrepreneur").
2.  **Formulate Database Query**: Use standard SQL statements matching:
    *   `category` column (exact match).
    *   Keywords inside `title` and `description` using SQL `LIKE %keyword%` parameters.
3.  **Output Structure**: Return a list of matching scheme records with details of their benefits, category, and eligibility parameters.

## Example Usage

### Input Search Context:
> "I want to apply for a business loan to set up a boutique."

### Search Query Parameters:
*   Category/Keyword: `Women Entrepreneur`, `Business Owner`, `loan`
*   Target SQL Matches: `Stand-Up India Scheme`, `Mudra Loan Yojana for Women`

### Output Search Results:
```json
[
  {
    "id": 6,
    "title": "Stand-Up India Scheme",
    "category": "Women Entrepreneur",
    "benefit_details": "Bank loans between ₹10 lakh and ₹1 crore covering up to 75% of the project cost."
  },
  {
    "id": 7,
    "title": "Mudra Loan Yojana for Women (Mahila Udyami Scheme)",
    "category": "Women Entrepreneur",
    "benefit_details": "Collateral-free business loans up to ₹10 Lakh with discounted interest rates."
  }
]
```
