# Filament and Livewire conventions

Read the root `AGENTS.md` and `app/AGENTS.md` first.

## Panels

- `admin`: back office, full resources, reports, user management.
- `customer`: customer self-service, scoped to the authenticated customer.
- Resources are discovered from `app/Filament/Resources` and `app/Filament/Customer/Resources`.
- Do not move resources between panels without checking routes, policies, and navigation.

## Authorization

- Every new resource or page needs a policy and Shield permission.
- Implement `canViewAny`, `canView`, `canCreate`, `canEdit`, `canDelete` as appropriate.
- Use `$this->authorize()` in Livewire actions that mutate data.
- Do not add `Gate::before` bypasses or scattered role checks in views.

## Resources

- Follow the existing shape: `form()`, `table()`, `getPages()`, `getRelations()`.
- Use Filament components before custom Blade.
- Format money with `number_format($state, 2)`, matching existing resources.
- Keep navigation groups consistent: Promotion, Report, User Management.
- Use `->deferLoading()` and sensible pagination for large tables.
- Add `->searchable()` / `->sortable()` only on indexed or cheap columns.

## Livewire

- Use `wire:key` in every loop.
- Use `#[Computed]` for derived state.
- Validate on the component and return field-level errors.
- Use `wire:model.live` sparingly.
- Do not query models directly in Blade.
- Use Filament notifications for feedback.

## UI assets

- Edit theme source in `resources/css/filament/admin/`.
- Do not edit `public/css/filament/admin/theme.css` or `public/build/`. Run `npm run build`.

## States

- Every form field needs a label and an error state.
- Tables need useful empty states.
- Actions need loading/disabled states.
- Preserve keyboard focus and the brand color `#1592E9`.
