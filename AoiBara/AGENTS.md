<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>

# AoiBara – Codex Project Instructions

## 1. Project Overview

AoiBara is a Laravel Full-stack MVC web application. Frontend and Backend are maintained in one Laravel repository. Do not create a separate Frontend project or introduce an independent API architecture without approval from the Backend-Database team lead.

## 2. Mandatory Documentation

Before performing a project task, read these files from the `docs/` directory:

1. `docs/README.md` – Documentation index and working rules.
2. `docs/PROJECT_MASTER.md` – Project context, architecture, scope, and responsibilities.
3. `docs/CURRENT_STATUS.md` – Confirmed implementation status and open items.
4. `docs/DECISION_LOG.md` – Approved decisions and pending decisions.

Then read the relevant technical document:

- Frontend/UI tasks: `docs/FRONTEND_SPEC.md`.
- Backend, Database, Models, Migrations, Eloquent, or business logic: `docs/BACKEND_DATABASE.md`.
- When the documents disagree, also read `docs/DECISION_UPDATE_2026-11-30.md` and follow the latest approved decision.

Do not assume an unfinished feature has already been implemented. Treat the central handover as business context and the decision log/update as the record of later clarifications.

## 3. Authority and Decision Rules

The Backend-Database team lead has final technical authority over:

- System architecture.
- Database analysis, schema, migrations, models, and Eloquent relationships.
- Official field names and data structures.
- Business rules and application workflows.
- Authentication, authorization, and permissions.
- API contracts and Backend data delivery.

Frontend follows approved Backend-Database decisions. Do not independently invent or change technical decisions that belong to Backend-Database.

The project coordinator defines product requirements, coordinates tasks, and reviews deliverables. If an instruction conflicts with an approved technical decision, identify the conflict and obtain the team lead's decision before changing technical behavior.

## 4. Frontend and UI Scope

Frontend is responsible for **all user interfaces** in the approved product scope:

- Public/Guest interfaces, including browsing, searching/filtering, story details, and registration.
- Reader interfaces, including reading, account, coin/VIP-related screens, and reader utilities.
- Admin interfaces for the single Admin role, including story/chapter/genre management, user management, coin packages and transactions, comment moderation, and system statistics.

There is no Author interface or Super Admin interface. The older Reader-only Release 1 restriction is superseded by the updated project decision.

Frontend may help with work outside UI when it is genuinely necessary and coordinated with the Backend-Database lead. This does not authorize Frontend or Codex to decide business rules, permissions, schema, Backend architecture, or API contracts.

Prioritize core functions before supporting functions. Core work includes account/access, story discovery and reading, Admin content management, and coin/payment/VIP flows. Supporting work follows once the core flows are stable: library/following, reading history, notifications, reading preferences, comments, and statistics. Follow `docs/PROJECT_MASTER.md` and the latest decision update for detail.

Use Laravel Blade, HTML, CSS, Bootstrap 5, Vanilla JavaScript, and the approved project toolchain. Preserve the approved Dark Theme, design Desktop first, and ensure Mobile responsiveness. Use mock data while Backend integration is unavailable. Do not shift business decisions or payment/security logic into the browser.

Before Frontend integrates with Backend, there must be an agreed communication contract for the relevant flows. The contract must specify whether a web Route/Blade or API is used and define the necessary request, validation, authentication/authorization, response, and error behavior. Do not invent endpoints or response formats. Laravel MVC/Blade is the current architecture; do not assume every feature uses REST.

## 5. Backend and Database Rules

- Follow `docs/BACKEND_DATABASE.md`, `docs/DECISION_LOG.md`, and the latest approved decision update.
- The old Database design is discarded as the basis for future work. Analyze and design the new Database from scratch from approved business requirements. Do not treat the older 13-table/12-model material as the target schema.
- Work through business entities, attributes, keys, relationships, ERD, review/approval, and only then migrations and verification.
- Do not infer unspecified fields, enum values, statuses, relationships, or API contracts.
- Inspect the repository before creating or changing Models, Controllers, Routes, or Migrations.
- Never run destructive database commands or delete database data without explicit approval for that action.
- Do not modify `.env`, credentials, or private configuration.

## 6. Working Rules

Before changing application code:

1. Inspect the existing project structure and relevant files.
2. Read the applicable project documents.
3. Identify the exact files and behavior affected.
4. For significant architectural or data changes, explain the intended change and wait for the required Backend-Database decision.
5. Keep changes within the assigned scope and avoid unrelated edits.

While working:

- Preserve existing conventions and naming unless an approved decision changes them.
- Avoid unnecessary dependencies and duplicate functionality.
- Do not overwrite unrelated work.
- Do not commit secrets or local runtime files.

After changes:

1. Summarize files changed and why.
2. Explain important implementation decisions and impacts.
3. Run relevant checks when requested or appropriate, and report results accurately.
4. Identify errors, unverified behavior, and decisions still needed from Backend-Database.
5. Update relevant documentation when an approved project decision or confirmed implementation status changes.

Never claim a feature works unless it has actually been verified.

## 7. Git Rules

- Work only within the assigned repository and task scope.
- Do not directly commit or push to `main` unless explicitly authorized.
- Use a separate feature branch for development tasks when required by the project workflow.
- Inspect Git changes before committing.
- Do not overwrite or discard another contributor's changes.
- Do not commit `.env`, `vendor`, `node_modules`, or generated runtime files.
- Submit changes for review before merging into `main`.

## 8. Documentation and Conflict Resolution

Project documentation records approved decisions and context. When documents conflict:

1. Check `docs/DECISION_LOG.md` and the latest approved decision update.
2. Check the relevant technical specification.
3. Check `docs/CURRENT_STATUS.md` for implementation status.
4. Do not silently resolve significant conflicts.
5. Ask the Backend-Database team lead when a technical decision is required.

Do not treat suggestions, assumptions, or unfinished work as approved decisions. A newer approved decision supersedes an older conflicting instruction.

## 9. General Instruction

Develop AoiBara consistently with the approved architecture, newly designed Database, full UI scope, and project decisions. Accuracy, compatibility, maintainability, and controlled changes take priority over unnecessary complexity or speed.
