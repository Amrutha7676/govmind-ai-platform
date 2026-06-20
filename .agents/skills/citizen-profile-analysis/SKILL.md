---
name: citizen-profile-analysis
description: Extracts demographic and socio-economic attributes of a citizen (age, state, category, annual income, occupation, gender) from conversational chat messages.
---

# Citizen Profile Analysis Skill

This skill is designed to parse natural language conversations with citizens to extract, standardize, and structure their demographic and socio-economic profiles.

## Instructions
1.  **Analyze User Input**: Scan the conversation transcript for details concerning the user's age, location, occupation, gender, social category, and income.
2.  **Standardize Extractable Entities**:
    *   `age`: Integer representation.
    *   `state`: Proper noun state name (e.g., "Maharashtra", "Tamil Nadu").
    *   `category`: One of `General`, `OBC`, `SC`, `ST`.
    *   `annual_income`: Numeric value in INR. Standardize multipliers (e.g., "1.5 Lakhs" or "1.5L" becomes `150000`).
    *   `occupation`: One of `Student`, `Farmer`, `Entrepreneur`, `Unemployed`, `Senior Citizen`, `Business Owner`.
    *   `gender`: One of `Male`, `Female`, `Other`.
3.  **Formulate Output**: Return a clean JSON block representing the updated citizen profile. Do not invent details; represent missing properties as `null`.

## Example Usage

### Input Chat:
> "Hello! I am a 21 year old student from Pune. My family income is around 1.8 Lakhs per year. I am looking for scholarships."

### Extracted Profile Output:
```json
{
  "age": 21,
  "state": "Maharashtra",
  "category": "General",
  "annual_income": 180000.00,
  "occupation": "Student",
  "gender": null
}
```
