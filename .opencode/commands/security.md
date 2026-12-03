---
description: Run a security and threat-model review
agent: build
---

Load the `@security-review` skill.

Use the `reviewer` subagent to review:

$ARGUMENTS

Model assets, actors, trust boundaries, and STRIDE. Check authz, IDOR, PII, uploads, payment idempotency, SSRF, rate limits, and logging. Return findings by severity with evidence, and map each finding to a test. End with a threat model under `docs/07-security/`.
