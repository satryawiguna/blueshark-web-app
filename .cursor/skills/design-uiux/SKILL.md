---
name: design-uiux
description: Design the user experience for a feature across Filament, Livewire, and Blade screens. Use when you need user flows, screen states, validation UX, accessibility, responsive behavior, copy, and implementation mapping.
---

# Design UI/UX

Define the experience before building it. Do not edit code in this skill.

## When to use

- A new screen, form, wizard, table, or report.
- A change to an existing customer or admin flow.
- A flow with empty, loading, error, or permission states.
- A change that affects accessibility or mobile usage.

## Inputs

- The PRD and architecture.
- Existing screens and components.
- Brand and accessibility rules in `.cursor/rules/50-uiux.mdc`.

## Steps

1. Read the PRD, the current screen, and the relevant Livewire/Filament components.
2. State the user goal and the entry points.
3. Draw the flow with Mermaid, including branches and errors.
4. List each screen and its primary action.
5. Define the four states for each screen: empty, loading, error, success.
6. Define interactions: primary/secondary actions, destructive confirmations, keyboard behavior.
7. Define validation per field: rule, message, when shown.
8. Define accessibility: labels, focus order, contrast, error association, reduced motion.
9. Define responsive behavior at 375px, 768px, and 1280px.
10. Write the copy for buttons, empty states, errors, and confirmations.
11. Map each element to a Filament or Livewire component.
12. Define the visual verification steps and screenshots to capture.

## Output

Create `docs/04-uiux/UX-###-<slug>.md` from `docs/templates/uiux-spec.md`.

## Quality bar

- No screen is specified only in the happy state.
- Every field has a validation message.
- Accessibility is concrete, not a checklist copied from a blog.
- The design fits the existing brand (`#1592E9`), panel, and component patterns.
- Mobile customer flows are usable at 375px.

## Handoff

End with inputs used, decisions, open questions, and `Next agent: planner`.
