---
name: design-uiux
description: Design UI and UX flows for Blueshark BERP surfaces (Filament admin/customer, Livewire, public pages) with states, accessibility, and interaction rules. Use before implementing a screen or flow.
---

# Design UI/UX

## When to use

Use when a change adds or modifies a screen, table, form, wizard, receipt, or customer-facing flow.

## Inputs

- The PRD and architecture.
- Existing Filament resources, Livewire components, and Blade views.
- Brand rules: primary `#1592E9`, existing theme.

## Procedure

1. Identify the actor, the job, and the entry point.
2. Map the flow step by step, including back, cancel, and resume.
3. Define the data shown and the actions available at each step.
4. Define empty, loading, error, and success states.
5. Define validation and error placement.
6. Define permissions and what each role sees.
7. Define accessibility: labels, focus order, keyboard, contrast, alt text.
8. Define responsive behavior for mobile and tablet.
9. Define the copy for critical messages.

## Output

Publish a `UX-###` page under **UI/UX**:

```markdown
# UX-### — <title>

## Actor and job
## Flow
## Screens and components
## States
- Empty / Loading / Error / Success
## Validation and errors
## Permissions
## Accessibility
## Responsive behavior
## Copy
## Open questions
## Handoff
```

Update the **Docs Index**.

## Quality checklist

- Every screen has all four states.
- Destructive actions require confirmation.
- Money and dates are formatted consistently.
- Keyboard and screen-reader paths are defined.
- No authorization decision is left to the UI.
- Screenshot or recording is required in the PR.

## Handoff

Next agent: `planner` for the implementation plan.
