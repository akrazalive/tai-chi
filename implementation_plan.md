# Implementation Plan - AI-Assisted Triage System (ChatGPT Integrated)

## Goal Description
Implement an intelligent triage system using **ChatGPT (OpenAI)** to analyze new tickets.
To "train" the model on your specific rules, we will use **Context Injection**: We will dynamically fetch your specific **Priority Levels**, **Issue Types**, and **Billing Rules** from the database and feed them into the AI's prompt. likely giving it the "Rubric" for grading.

## User Review Required
> [!IMPORTANT]
> **OpenAI API Key Required**: You must add `OPENAI_API_KEY=sk-...` to your `.env` file.

## Proposed Changes

### Dependencies
-   Run `composer require openai-php/laravel`

### Database
#### [NEW] [Migration: add_ai_confidence_to_tickets](file:///e:/laravel/sensys/database/migrations/2025_12_14_000000_add_ai_checks_to_tickets.php)
-   Add `ai_confidence_score` (float 0-100).
-   Add `ai_analysis_raw` (json).

### Backend Logic
#### [NEW] [TicketTriageService.php](file:///e:/laravel/sensys/app/Services/TicketTriageService.php)
-   **Step 1: Fetch Context**: Retrieve all active `PriorityList` and `TicketTypeOfIssue` records from the DB.
-   **Step 2: Build Prompt**:
    -   "You are a Triage Assistant. Here are the valid Priority Levels: [1: High, 2: Medium...]"
    -   "Here are the Billing Rules: [Features are billable, Bugs are not...]"
    -   "Analyze this ticket title: '{title}'..."
-   **Step 3: Call API**: Send to OpenAI.
-   **Step 4: Parse**: Extract JSON result and save.

#### [MODIFY] [TicketController.php (API)](file:///e:/laravel/sensys/app/Http/Controllers/api/v1/TicketController.php)
-   Integrate the Service in `create_ticket`.

#### [MODIFY] [TicketController.php (Admin)](file:///e:/laravel/sensys/app/Http/Controllers/admin/TicketController.php)
-   Restore eager loading for `priority` and `work_type`.

### Frontend (Admin)
#### [MODIFY] [detail.blade.php](file:///e:/laravel/sensys/resources/views/admin/tickets/detail.blade.php)
-   Display AI Confidence Score and Reasoning.

## Verification Plan
1.  **Configure `.env`**.
2.  **Create Ticket**: "My laptop is on fire" (Expect High Priority).
3.  **Create Ticket**: "Need a new logo on report" (Expect Feature/Billable).
4.  **Verify**: Check that the AI selected the correct *Database ID* for the priority, proving it understood the specific lists we sent it.
