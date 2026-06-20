---
name: recommendation-engine
description: Dynamic recommendation scoring engine that ranks government schemes for a user, assigning compatibility percentage scores and logic justifications.
---

# Recommendation Engine Skill

This skill calculates compatibility scores for government schemes based on the quality of the profile match and user intent overlap.

## Instructions
1.  **Read Inputs**:
    *   `profile`: Extracted user parameters.
    *   `schemes`: Array of schemes discovered by search.
2.  **Calculate Compatibility Score**:
    *   Start at base score = `100`.
    *   If `occupation` matches the scheme's primary target category: +0 deduction. If it is a secondary fit: -15.
    *   If `age` is close to the threshold margins (within 2 years of min or max limits): -10.
    *   If user has explicitly expressed interest in the scheme's category in the chat logs: +10 (max score 100).
    *   If eligibility fails for age, income, or gender: Score drops to 0 (Ineligible).
3.  **Generate Match Rationale**: Outline a user-friendly sentence explaining why the scheme is matching (e.g., "Highly compatible because you are a female entrepreneur looking for credit options.").
4.  **Format Output**: Return a list sorted by `match_score` descending.

## Example Usage

### Input:
*   Profile: `Student, 21 years old, 1.8 Lakhs income, Female`
*   Schemes: `National Means Cum Merit Scholarship` (Max Age = 16), `Prime Minister's Scholarship Scheme` (Age Range 17-25, Student, max income 6 Lakhs).

### Output Rankings:
```json
[
  {
    "scheme_id": 1,
    "title": "Prime Minister's Scholarship Scheme (PMSS)",
    "match_score": 100,
    "match_rationale": "Perfect match for a 21-year-old student with income under 6 Lakhs."
  },
  {
    "scheme_id": 2,
    "title": "National Means Cum Merit Scholarship",
    "match_score": 0,
    "match_rationale": "Ineligible due to age (limit is 16; current age is 21)."
  }
]
```
