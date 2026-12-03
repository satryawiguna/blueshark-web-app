# Route conventions

Read the root `AGENTS.md` and `app/AGENTS.md` first.

- Use named routes for anything the app links to.
- Keep public routes minimal. Public callbacks must verify the payload.
- Group auth middleware explicitly. Do not rely on a global middleware to protect new routes.
- The `notify/*` CSRF exception is intentional. Do not widen it.
- Keep `dev-login` restricted to `APP_ENV=local`.
- New API routes belong in `routes/api.php` and follow `app/Http/Controllers/Api/AGENTS.md`.
- Do not add a route that exposes another customer's data without an ownership check.
- Add a feature test for every new route: success, auth, validation, and authz.
