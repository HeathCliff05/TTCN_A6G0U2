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

AoiBara is a Laravel Full-stack MVC web application.

The project uses a single Laravel codebase for Frontend and Backend. Do not create a separate Frontend project or introduce an independent API architecture without approval.

## 2. Mandatory Documentation

Before performing any task, read

1. `docsREADME.md` – Project documentation index and instructions.
2. `docsPROJECT_MASTER.md` – Overall project context and architecture.
3. `docsCURRENT_STATUS.md` – Current implementation status.

Then read the relevant task-specific documents

- Frontend tasks `docsFRONTEND_SPEC.md`
- Backend and Database tasks `docsBACKEND_DATABASE.md`
- Approved decisions `docsDECISION_LOG.md`

Do not assume that an unfinished feature has already been implemented.

## 3. Authority and Decision Rules

The Backend-Database team lead has final technical authority over

- System architecture.
- Database schema and migrations.
- Models and Eloquent relationships.
- Official field names and data structures.
- Business rules and application workflows.
- Authorization and permissions.
- API contracts and Backend data delivery.

Frontend must follow approved Backend-Database decisions.

Do not independently invent or change technical decisions that belong to Backend-Database.

The project coordinator defines product requirements, coordinates tasks and reviews deliverables.

## 4. Frontend Restrictions

For Frontend tasks

- Follow `docsFRONTEND_SPEC.md`.
- Use Laravel Blade, HTML, CSS, Bootstrap 5, Vanilla JavaScript and the approved project toolchain.
- Preserve the approved Dark Theme design.
- Prioritize Desktop, then ensure Mobile responsiveness.
- Release 1 focuses only on Reader-facing interfaces.
- Use mock data where Backend integration is not yet available.

Do not independently

- Modify Models or Migrations.
- Change database schema or official field names.
- Implement or invent business rules.
- Invent API endpoints or response formats.
- Modify Backend authorization or permissions.
- Add Admin or Author interfaces to Release 1 without approval.

## 5. Backend and Database Restrictions

For Backend or Database tasks

- Follow `docsBACKEND_DATABASE.md`.
- Respect the approved Laravel MVC architecture.
- Preserve existing database structures unless an authorized change is requested.
- Do not invent unspecified fields, enum values, statuses, relationships or API contracts.
- Check existing code before creating new Models, Controllers, Routes or Migrations.
- Never run destructive database commands without explicit approval.

## 6. Working Rules

Before modifying code

1. Inspect the existing project structure.
2. Read the relevant documentation.
3. Identify the exact files affected.
4. Explain the intended changes when the task has significant architectural impact.
5. Do not make unrelated changes.

While working

- Preserve existing conventions and naming.
- Avoid unnecessary dependencies.
- Do not duplicate existing functionality.
- Do not overwrite unrelated work.
- Do not modify `.env`, credentials or private configuration.
- Do not commit secrets or local runtime files.

After modifying code

1. Summarize changed files.
2. Explain important implementation decisions.
3. Run relevant checks or tests when possible.
4. Report errors and unverified behavior honestly.
5. Identify any required Backend-Database decisions.
6. Update relevant documentation if an approved project decision or implementation status changes.

Never claim that a feature works unless it has actually been tested.

## 7. Git Rules

- Work only within the assigned repository and task scope.
- Do not directly commit or push to `main` unless explicitly authorized.
- Use a separate feature branch for development tasks.
- Inspect Git changes before committing.
- Do not overwrite or discard another contributor's changes.
- Do not commit `.env`, `vendor`, `node_modules` or generated runtime files.
- Submit changes for review before merging into `main`.

## 8. Documentation and Conflict Resolution

Documentation is the source of project context and approved decisions.

When documents conflict

1. Check `docsDECISION_LOG.md` for the latest approved decision.
2. Check the relevant technical specification.
3. Check `docsCURRENT_STATUS.md` for implementation status.
4. Do not silently resolve important technical conflicts.
5. Ask for clarification when a decision requires the Backend-Database team lead.

Do not treat suggestions, assumptions or unfinished work as approved decisions.

## 9. General Instruction

The goal is to develop AoiBara consistently with its approved architecture, database design, UI specifications and project decisions.

Accuracy, compatibility, maintainability and controlled changes take priority over unnecessary complexity or speed.
