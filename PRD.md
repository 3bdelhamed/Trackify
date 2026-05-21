# SYSTEM DIRECTIVE: TRACKIFY PRD
You are an expert Laravel and PHP 8.2+ developer. Your goal is to build "Trackify", a personal job application tracking system.

## 1. TECH STACK & STRICT DEPENDENCIES
- **Backend:** Laravel , PHP 8.2+
- **Database:** PostgreSQL
- **Admin/UI:** FilamentPHP v3 (No custom Blade/Livewire unless explicitly requested)
- **Roles/Auth:** spatie/laravel-permission
- **Logging:** spatie/laravel-activitylog
- **Styling:** TailwindCSS (via Filament)

## 2. ARCHITECTURE & CODING RULES
- **Strict Typing:** Use strict types (`declare(strict_types=1);`), return types, and typed properties on all PHP classes.
- **Enums:** Use PHP 8.1+ native Backed Enums for all predefined state lists.
- **Fat Models, Skinny Controllers:** Move business logic to Models, Custom Actions, or Services. 
- **Filament First:** Rely entirely on Filament Resources, Pages, and Widgets. Do not generate standard Laravel controllers or Blade views for CRUD operations.

## 3. DATABASE SCHEMA & MODELS
### Enums Required
- `ApplicationStatus`: wishlist, applied, hr_screening, technical_interview, assessment, final_interview, offer, rejected, accepted.
- `JobType`: full_time, part_time, contract, internship, freelance.
- `WorkMode`: remote, hybrid, on_site.
- `InterviewType`: hr, technical, behavioral, assessment, final.
- `ApplicationPriority`: low, medium, high.

### Models & Relationships
1. **User**
   - Has Many `JobApplication`, Has Many `Company`.
   - Setup with Laravel default + Spatie HasRoles trait.
2. **Company**
   - Fields: `name` (string), `industry` (string, nullable), `website` (string, nullable), `linkedin_url` (string, nullable), `location` (string, nullable), `hr_contact_name` (string, nullable), `hr_email` (string, nullable), `notes` (text, nullable).
   - Has Many `JobApplication`.
   - Belongs To `User`.
3. **JobApplication**
   - Fields: `job_title` (string), `location` (string, nullable), `salary_range` (string, nullable), `source_link` (string, nullable), `description` (text, nullable), `application_date` (date, nullable), `deadline` (date, nullable).
   - Enums: `status`, `job_type`, `work_mode`, `priority`.
   - Belongs To `User`, Belongs To `Company` (nullable).
   - Has Many `Interview`, Has Many `Attachment`.
4. **Interview**
   - Fields: `scheduled_at` (datetime), `meeting_link` (string, nullable), `notes` (text, nullable), `outcome_notes` (text, nullable).
   - Enums: `type`.
   - Belongs To `JobApplication`.
5. **Attachment** (For CVs, Cover Letters)
   - Fields: `file_path` (string), `file_type` (string), `original_name` (string).
   - Belongs To `JobApplication`.

## 4. FILAMENT UI REQUIREMENTS
- **CompanyResource:** Standard table and form. Include RichEditor for notes.
- **JobApplicationResource:** 
  - Form must include relationship selector for Company.
  - Form must include FileUpload for Attachments (Local disk).
  - Table must have filters for `status` and `priority`.
- **Kanban Board:** Implement an interactive Kanban board grouping `JobApplication` records by `status`. Drag-and-drop must update the database natively.
- **Dashboard Widgets:**
  - StatsOverviewWidget: Total Applications, Interviews count, Acceptance rate.
  - ChartWidget: Line chart showing applications created per month.

## 5. BUSINESS LOGIC & BACKGROUND JOBS
- **Activity Logging:** Attach Spatie Activitylog to the `JobApplication` model. Log specifically when the `status` attribute changes.
- **Commands:** Create `app:check-interviews`. Queries `Interview` model for records where `scheduled_at` is exactly 24 hours from `now()`.
- **Notifications:** Trigger database/email notification to `User` from the `app:check-interviews` command.

## 6. EXECUTION RULES FOR AI AGENT
1. Do not execute the entire PRD at once. 
2. Wait for the human to specify which "Phase" to build.
3. Always generate Migrations and Models before attempting Filament resources.
4. Do not remove or modify existing code unless it directly conflicts with the current phase objective.
5. If a package requires installation, provide the `composer require` command and wait for confirmation before writing implementation code.