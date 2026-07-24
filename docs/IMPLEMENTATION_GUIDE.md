
## 6. Git Workflow
- **Branching**: `main` (production), `develop` (integration), `feature/name`, `fix/name`.
- **Commit Messages**: `[Type] [Stage-ID]: Short descriptive message` (e.g., `feat 02: add login endpoint`).
- **Review**: Every PR requires at least one successful CI run and a review check.

## 7. Testing Policy
- **Unit Test**: Mandatory for all business logic.
- **Integration Test**: Mandatory for API controllers and Database layers.
- **End-to-End (E2E)**: Required for critical paths (Auth, Command Execution).
- **Regression Test**: Run automated suites before every merge.
- **Acceptance Test**: Manual sign-off based on feature specs.

## 8. Code Review Checklist
- Does it follow the defined architecture?
- Are all tests passing?
- Is documentation updated?
- Is there any hardcoded configuration?
- Are security best practices applied?
- Does it introduce unnecessary complexity?

## 9. AI Agent Rules
- **No Architectural Changes**: Never alter docs without user approval.
- **No API Changes**: Document change request before modifying endpoint code.
- **No Hardcoded Config**: Always use environment variables or settings services.
- **No Shortcuts**: If a library is needed, it must be approved first.
- **Docs First**: Always read the relevant documentation before writing a single line of code.

## 10. Project Completion Policy
- **Definition of Ready (DoR)**: Clear spec, assigned milestone, validated dependencies.
- **Definition of Done (DoD)**: Feature functional, tests green, docs updated, PR approved and merged.
