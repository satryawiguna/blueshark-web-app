# UI/UX conventions

Read the root `AGENTS.md` and `app/Filament/AGENTS.md` first.

## Visual language

- Brand primary: `#1592E9`. Use existing theme tokens.
- Dark mode is disabled for both panels.
- Use Tailwind 4 utilities and Filament components.
- Edit theme source in `resources/css/filament/admin/`; rebuild. Never edit generated CSS or `public/build/`.
- Preserve existing typography, spacing, and table density.

## Interaction

- Every screen has empty, loading, error, and success states.
- Disable submit buttons while in flight.
- Confirm destructive actions with descriptive labels.
- One primary action per screen.
- Use Filament notifications, not `alert()`.

## Forms

- Visible labels, not only placeholders.
- Field-level errors plus a summary for long forms.
- Correct input types and autocomplete.
- Group related fields. Keep the primary action reachable on mobile.
- Never leak another customer's data into a form.

## Tables

- Useful empty state.
- Show active filters and a reset action.
- Format money `RM 1,234.50` with `number_format($state, 2)`.
- Paginate large datasets.
- Keep row actions discoverable on touch devices.

## Accessibility (WCAG 2.2 AA)

- Keyboard access, visible focus, sufficient contrast.
- Do not rely on color alone for status.
- Associate errors with fields.
- Respect reduced motion.
- Semantic headings and landmarks.
- Meaningful alt text.

## Responsive

- Mobile-first for customer flows.
- POS usable on tablet widths.
- Test 375px, 768px, 1280px.
- Do not hide critical actions on small screens.

## Verification

- Run `npm run build` after theme/JS changes.
- Capture screenshots for UI changes.
- Test empty, error, and loading states.
