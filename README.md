# Monograph & Thesis Management — Backend API

Laravel API powering a university system for managing the submission, 
review, and distribution workflow of student monographs and theses.

## Overview

Faculty managers register monographs/theses on behalf of one or more 
students. Each project moves through a fixed 7-step workflow — steps are 
strictly sequential and cannot be skipped or reopened once completed. Step 5 
(hard copy distribution) requires approval from every faculty manager in the 
project's department, plus the librarian, before the workflow can advance to 
step 6.

## Tech Stack

- Laravel (PHP)
- MySQL
- Laravel Sanctum (authentication)
- spatie/laravel-permission (roles)

## User Roles

| Role | Capabilities |
|---|---|
| `super_admin` | Full access to all projects and system data |
| `faculty_manager` | Registers projects, acts on workflow steps within their department |
| `librarian` | Approves hard copy distribution (step 5), university-wide |

## The 7-Step Workflow

1. **Registration** — creating the project record is step 1. A project with 
   more than one author is automatically treated as a group project (this is 
   derived from author count, never stored as a flag).
2. Title & Abstract
3. Supervisor Approval
4. Committee Review
5. **Hard Copy Distribution** — requires approval from every faculty manager 
   in the project's department plus the librarian(s). Approvers are assigned 
   once, at project creation. The step only advances once every assigned 
   approver has confirmed.
6. Final Archiving
7. Completion

`current_step` on the `projects` table is the single source of truth for 
workflow
