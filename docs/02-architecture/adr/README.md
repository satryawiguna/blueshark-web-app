# Architecture decision records

Purpose: record irreversible or cross-cutting decisions with context and consequences.

Use `docs/templates/adr.md`.

Store ADRs as `ADR-###-<slug>.md`.

ADRs are immutable once accepted. To change a decision, create a new ADR, set `supersedes`, and update the old ADR's `superseded_by`.
