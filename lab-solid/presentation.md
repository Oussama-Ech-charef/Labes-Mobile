---
marp: true
theme: gaia
paginate: true
size: 16:9
author: oussama bekkali
---

<!-- _class: lead -->

# SRP — Single Responsibility Principle

**Separate responsibilities**

**Student:** Bekkali Oussama  
**Supervisor:** ES-SARRAJ Fouad

---

## Presentation outline

1. SRP definition
2. Project context
3. Problem
4. Responsibilities
5. PHP example
6. Implementation and verification

---

## Technical context

- **PHP 8.5.10 CLI** executes the example.
- **Markdown** documents the lab.
- **Marp** renders the presentation.
- **No dependencies** are required.

> The task objects and records are educational simulations, not application code.

---

## What is SRP?

> A class should have one main responsibility.

- One main reason to change.
- Separate business calculations from presentation.
- Make changes easier to understand and test.

In this lab, SRP is applied to task status reporting.

---

## Project context

The software project management example uses:

- `Task` — a simulated project task.
- `TaskStatus` — represented by status strings.
- Task summary — counts tasks by status.

The reporting code has two distinct concerns:

1. Count tasks.
2. Format the report.

---

<!-- _class: light -->

## Problem: mixed responsibilities

- Counting and presentation are in the same class.
- Changing the output format may require changing `Task`.
- The summary behavior becomes harder to test independently.
- Future changes can affect unrelated behavior and create regressions.

---

## Future project problem solved by SRP

As the project grows, new needs may require:

- Additional task statuses.
- A different summary format.
- Report export to HTML or another channel.
- Reuse of counting logic in another feature.

SRP reduces the risk of one change breaking another responsibility.
Each future change can focus on the class that owns that concern.

---

## SRP solution

- `TaskStatusSummary` counts status values.
- `TaskSummaryPresenter` formats the report.
- `Task` stores educational task data.

Each class has a separate main responsibility.

---

## Why SRP improves this design

- Counting is separate from output formatting.
- Classes can be tested and reused independently.
- Changes remain focused:
  - status rules → summary class
  - terminal format → presenter class
- The code follows one responsibility principle rather than mixing concerns.

---

## Running the SRP example

From `lab-solid`:

php --version
php .\SRP\example1.php
php .\SRP\example2.php

`example1.php` demonstrates the split responsibilities.

`example2.php` shows the same behavior without SRP.

---

<!-- _class: light -->

## Demo

1. Run the SRP example.
2. Observe task counts by status.
3. Compare counting logic with presentation logic.
4. Add or change a task status.
5. Verify that the summary remains correct.

<!-- Placeholder: terminal screenshot of the SRP result -->

---

## Expected output

```text
Task summary
todo: 2
in_progress: 1
```

- Two tasks have `todo` status.
- One task has `in_progress` status.
- The result demonstrates separate counting and presentation.
