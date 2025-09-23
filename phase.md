# eVote Implementation Plan (Actionable Checklist)

This file tracks the full implementation of the Laravel-based voting platform, structured as phases with clear, testable tasks. Check items off as you complete them.

## 0) Project Setup
- [x] Ensure PHP 8.2+, Composer, Node 18+ are installed
- [x] Configure `.env` and `APP_NAME=eVote`
- [x] Pick database (SQLite/MySQL/PostgreSQL) and configure in `.env`
- [x] Run base migrations `php artisan migrate` (ensure DB file/table exists)
- [x] Install authentication scaffolding (Breeze preferred)
  - [x] `composer require laravel/breeze --dev`
  - [x] `php artisan breeze:install blade`
  - [x] `npm install && npm run build` (or `npm run dev` for local)
  - [x] `php artisan migrate`

## 1) Packages
- [x] Roles & permissions: `spatie/laravel-permission`
  - [x] `composer require spatie/laravel-permission`
  - [x] Publish & migrate: `php artisan vendor:publish --provider="Spatie\\Permission\\PermissionServiceProvider"` then `php artisan migrate`
- [ ] (Optional) Auditing: `owen-it/laravel-auditing` or equivalent
  - [ ] `composer require owen-it/laravel-auditing`
  - [ ] Publish & migrate
- [ ] (Optional) Export: `maatwebsite/excel`
  - [ ] `composer require maatwebsite/excel`
  - [ ] Publish config (optional)

## 2) Database Design & Migrations
- [x] `users` (extend default): add fields
  - [x] `id_card_number` (unique), `status` enum: active/suspended/blocked
  - [x] Migration to add columns to `users` table
- [x] `candidates`
  - [x] `id`, `name`, `position`, `party`, `constituency`, `slogan`, `program` (long text), `campaign_description` (long text), `start_date`, `end_date`, `photo_path`, `created_by`
- [x] `polls`
  - [x] `id`, `title`, `description`, `start_date`, `end_date`, `created_by`
- [x] `poll_candidate` (pivot)
  - [x] `poll_id`, `candidate_id` (composite unique)
- [x] `votes`
  - [x] `id`, `poll_id`, `candidate_id`, `voter_id`, timestamps
  - [x] Unique composite index on `(poll_id, voter_id)`
- [ ] (Optional) `audit_logs`
  - [ ] `id`, `user_id`, `action`, `model_type`, `model_id`, `ip`, `user_agent`, `created_at`
- [x] Run `php artisan migrate`

## 3) Roles & Authorization Setup
- [x] Create roles: Admin, ElectionOfficer, CandidateManager, Voter
- [x] Seed roles and a default admin user
- [x] Assign default role to new registrations (e.g., `Voter`)
- [x] Middlewares
  - [x] `AdminMiddleware`
  - [x] `ElectionOfficerMiddleware`
  - [x] `CandidateManagerMiddleware`
  - [x] `VoterMiddleware`
- [x] Route protection using role middleware

## 4) Phase 1 — Authentication & Roles
- [x] Registration & login working via Breeze
- [x] Role assignment upon registration (default Voter)
- [x] Admin-only panel access guarded by middleware

## 5) Phase 2 — Admin Features
- [x] Admin Dashboard: key stats (users, candidates, polls, votes)
- [x] User Management
  - [x] List/search/filter users
  - [x] Create/update/delete users
  - [x] Assign roles
  - [x] Block/unblock/suspend accounts (affects login & voting)
- [x] Candidate Management (quick list view for admins)
- [x] Reports
  - [x] User reports (filter by role/status; CSV/Excel export)
  - [x] Election reports (poll statistics; CSV/Excel export)
  - [x] Candidate reports (filter by party/constituency)
- [ ] Audit Management
  - [ ] Recent activity feed (last N events)
  - [ ] Full audit logs page with filters

## 6) Phase 3 — Election Officer Features
- [x] Analytics page (polls, votes, candidates overview)
- [x] Candidate Approval
  - [x] List pending candidates
  - [x] Approve/reject with reason
- [x] Election Management
  - [x] Create elections with status management
  - [x] Election lifecycle (draft → active → closed)
  - [x] Link/unlink candidates to elections
  - [x] Election activation/deactivation
  - [x] View election results and winners
  - [x] Multi-vote election support

## 7) Phase 4 — Candidate Manager Features
- [x] Candidate profile management
  - [x] Update party, slogan, constituency
  - [x] Manage program & campaign description
  - [x] Upload profile photo
  - [x] Set campaign period (start/end)
  - [x] View associated polls

## 8) Phase 5 — Voter Features
- [ ] Candidate browsing (search/filter by party/position/constituency)
- [ ] Poll participation
  - [ ] View active polls (time-window filtered)
  - [ ] Cast one vote per poll (server-side enforce + DB unique)
  - [ ] Prevent multiple votes (handle race conditions)
  - [ ] Restrict after poll ends

## 9) Security & Validation
- [ ] Enforce one vote per user per poll with unique index
- [ ] Validate candidate approval actions limited to ElectionOfficer
- [ ] Blocked/suspended users cannot login or vote
- [ ] CSRF protection verified; inputs sanitized and validated
- [ ] Strong password policies and hashing (Laravel defaults)
- [ ] Rate-limit sensitive endpoints (login, voting)

## 10) Testing
- [ ] Unit tests for models (relations, scopes, policies)
- [ ] Feature tests for roles & permissions
- [ ] Feature tests for voting logic
  - [ ] Duplicate vote prevention
  - [ ] Voting only in active window
  - [ ] Blocked/suspended users
- [ ] Browser tests (optional) for key flows

## 11) Deployment Plan
- [ ] Prepare `.env` for production (keys, DB, mail, cache)
- [ ] Run migrations on target env
- [ ] Seed roles and admin
- [ ] Deploy (Forge/VPS/Shared)
- [ ] Enable SSL (Let’s Encrypt) and caching
- [ ] Configure queues (for jobs/events if used)

## 12) Future Enhancements (Optional)
- [ ] Real-time updates (Pusher/WebSockets) for live results
- [ ] Two-factor authentication (2FA)
- [ ] Public API for mobile/3rd party integrations
- [ ] Multi-language (Laravel localization)
- [ ] Blockchain-backed vote ledger (transparency/immutability)

---

### Notes & Acceptance Criteria
- Each feature should have:
  - Controller(s), Form Requests (validation), Policies (authorization), Views (Blade), and Routes
  - Tests covering happy paths and failure modes
  - Clear UX copy and accessible UI (Tailwind, keyboard navigation)
  - Logging where security/approval events occur

### Quick Commands
```bash
# Dev
composer run dev
# or
php artisan serve
npm run dev

# Migrations
php artisan migrate

# Seed roles and an admin (create a custom seeder)
php artisan db:seed --class=RoleAndAdminSeeder
```

## Appendix — Original High‑Level Plan

The following is the original brainstorming plan kept here for reference. The actionable checklist above is the authoritative implementation tracker.

📌 Work Plan for Laravel Voting System
1. Project Setup

Install Laravel (latest version).

Configure database (MySQL/PostgreSQL recommended).

Set up authentication (Laravel Breeze or Jetstream).

Install necessary packages:

spatie/laravel-permission → for role & permission management.

laravel-auditing (optional) → for audit trail logs.

laravel-excel → for exporting reports (CSV, Excel).

2. Database Design

Define main tables and relationships:

Users

id, name, email, password, ID card number, role, status (active/suspended/blocked).

Candidates

id, name, position, party, constituency, slogan, program, campaign description, start_date, end_date, photo, created_by.

Polls/Elections

id, title, description, start_date, end_date, created_by.

Poll_Candidate (pivot table)

poll_id, candidate_id.

Votes

id, poll_id, candidate_id, voter_id, created_at.

Audit Logs

id, user_id, action, model_type, model_id, timestamp.

3. Role & Authorization Setup

Define roles: Admin, Election Officer, Candidate Manager, Voter.

Create middlewares:

AdminMiddleware

ElectionOfficerMiddleware

CandidateManagerMiddleware

VoterMiddleware

Assign role-based permissions.

4. Feature Development Roadmap
🔹 Phase 1 – Authentication & Roles

Implement user registration & login.

Assign default roles.

Secure routes with role-based middleware.

🔹 Phase 2 – Admin Features

Dashboard: statistics (users, candidates, polls, votes).

User Management:

CRUD users.

Assign roles.

Block/unblock/suspend accounts.

Link/unlink candidate managers to candidates.

Candidate Management: minimal list view.

Reports:

User reports (filterable by role/status).

Election reports (poll statistics).

Candidate reports (filterable by party).

Audit Management:

View recent activity logs.

Detailed audit logs page.

🔹 Phase 3 – Election Officer Features

Election Analytics: statistics on polls, votes, candidates.

Candidate Approval:

List of pending candidates.

Approve/reject applications.

Poll Management:

Create/edit/delete elections.

Link candidates to polls.

🔹 Phase 4 – Candidate Manager Features

Manage assigned candidate profile:

Update details (party, slogan, constituency).

Add/update campaign description, program, social links.

Upload profile photo.

Set campaign period.

See associated polls.

🔹 Phase 5 – Voter Features

Candidate browsing (all candidates with profiles).

Poll participation:

View active polls.

Cast one vote per poll.

Prevent multiple votes per poll.

Restrict access after poll ends.

5. Security & Validation

One vote per poll per user → enforce with unique constraint (poll_id, voter_id).

Validate candidate approval only by election officer.

Restrict suspended/blocked users from logging in or voting.

CSRF protection, input sanitization, and password hashing.

6. Testing

Write unit tests for models and controllers.

Write feature tests for roles and voting logic.

Test security: blocked/suspended users, duplicate votes, expired polls.

7. Deployment Plan

Configure environment (.env for production).

Run database migrations & seed roles.

Deploy to hosting (VPS/Shared/Laravel Forge).

Enable SSL & caching for performance.

8. Future Enhancements (Optional)

Real-time vote count updates (using Pusher or WebSockets).

Two-factor authentication for voters.

API for mobile integration.

Multi-language support.

Blockchain-based vote ledger for transparency.