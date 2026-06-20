---
name: eligibility-check
description: Checks a citizen profile against specific scheme eligibility constraints (age limits, income limits, gender, occupation) to identify passing and failing criteria.
---

# Eligibility Check Skill

This skill analyzes eligibility constraints for a government scheme and matches them against the user's demographic profile.

## Instructions
1.  **Read Constraints**: Parse the scheme constraints:
    *   `min_age` and `max_age` (inclusive bounds).
    *   `max_income` (maximum ceiling, citizen income must be less than or equal to this).
    *   `eligible_occupations` (comma-separated list, e.g., "Farmer", "Student").
    *   `eligible_genders` ("All", "Female", "Male").
2.  **Evaluate Profiles**: For the given citizen profile, check:
    *   `profile.age` is within `[min_age, max_age]`.
    *   `profile.annual_income` <= `max_income`.
    *   `profile.occupation` matches one of the values in `eligible_occupations` (case-insensitive check).
    *   `profile.gender` matches `eligible_genders` or `eligible_genders` is 'All'.
3.  **Output Match Result**: Determine a pass/fail outcome for each parameter. Generate a mismatch warning for failing properties.

## Example Usage

### Citizen Profile:
```json
{
  "age": 21,
  "state": "Maharashtra",
  "category": "General",
  "annual_income": 180000.00,
  "occupation": "Student",
  "gender": "Female"
}
```

### Scheme Constraints:
*   Scheme Name: `Prime Minister's Scholarship Scheme`
*   Constraints: `min_age = 17`, `max_age = 25`, `max_income = 600000.00`, `eligible_occupations = "Student"`, `eligible_genders = "All"`.

### Evaluation Result:
```json
{
  "is_eligible": true,
  "checks": {
    "age": "Pass (21 is between 17 and 25)",
    "income": "Pass (180,000 <= 600,000)",
    "occupation": "Pass (Student matches Student)",
    "gender": "Pass (Female matches All)"
  }
}
```
