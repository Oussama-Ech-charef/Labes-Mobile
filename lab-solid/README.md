# SRP — Single Responsibility Principle

## 1. Need for the technical project

- A software project management report needs to count task statuses.
- Counting tasks and formatting a report are separate concerns.
- Mixing both concerns in `Task` makes future changes harder to test and maintain.
- SRP helps the project evolve independently: status rules can change without rewriting presentation logic.
- The domain objects and data are educational simulations, not application code.
- Run with PHP 8.5.10 and no additional dependencies.

**Quick Start** — from `lab-solid`:

```powershell
php --version
php .\SRP\example1.php
php .\SRP\example2.php
```

## 2. Concepts and techniques to learn

- **SRP — Single Responsibility Principle:** give a class one main responsibility (count task statuses in `TaskSummary`, not in `Task`).
- **Responsibility separation:** keep task data, status counting, and report formatting in the concerns that own them.
- **Future change:** changing the report output should not require changing the status-counting rules.
- **Comparison:** run [example1.php](./SRP/example1.php) for the SRP-oriented design and [example2.php](./SRP/example2.php) for the mixed-responsibility design.
- **Tutorial:** follow [SRP tutoriel.md](./SRP/tutoriel.md).

## 3. Expected outcome

> **Prompt for an AI:**
>
> Prepare an SRP lab for a PHP project management context involving educational `Task` records and task-status summaries. Create a tutorial in `lab-solid/SRP/tutoriel.md` that explains the objective, problem, files, execution flow, expected output, verification steps, project context, and future problem solved by SRP. Compare the SRP-oriented `example1.php` with `example2.php`, which keeps counting and presentation inside `Task`. Keep both examples short and executable with PHP 8.5.10. Clearly identify all domain objects and records as educational simulations. Do not mention OCP, LSP, ISP, or DIP.
