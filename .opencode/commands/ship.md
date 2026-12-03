---
description: Orchestrate a feature from discovery to merged code
agent: build
---

Load the `@ship-feature` skill.

Ship this feature:

$ARGUMENTS

Triage the change, then run the gates: discovery/PRD, architecture/API/UI/DB design, plan, implementation, tests, security review, docs, and PR. Use the `architect`, `planner`, `implementer`, `tester`, and `reviewer` subagents. Stop at any gate that fails and report what is blocking.
