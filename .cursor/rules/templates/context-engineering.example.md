# Context Engineering Example

Walkthrough: implementing "Password Reset" with optimal AI context.

## 1. Problem Statement (user prompt)

```
Implement password reset flow per spec.
@docs/specs/password-reset.md
@src/features/auth/
Do not change unrelated auth flows.
```

## 2. Context Pack Assembly

| Asset | Purpose |
|-------|---------|
| `docs/specs/password-reset.md` | Acceptance criteria, API contract |
| `@src/features/auth/` | Existing patterns (hooks, API client) |
| `.cursor/rules/frontend/050-forms-and-api-client.mdc` | Auto via globs on edit |
| `.cursor/rules/security/010-security-fundamentals.mdc` | Always apply |

## 3. Spec Excerpt (minimal viable)

```md
## Acceptance Criteria
- [ ] User requests reset via email
- [ ] Token expires in 1h, single use
- [ ] Rate limit: 5 requests / hour / IP

## API
POST /auth/forgot-password { email }
POST /auth/reset-password { token, newPassword }
```

## 4. Agent Plan (Explore → Plan → Implement)

**Explore findings:**

- Auth API client in `lib/api/endpoints/auth.ts`
- Forms use React Hook Form + Zod
- Toasts via `useToast` hook

**Plan:**

1. Add Zod schemas (shared if monorepo)
2. Add API client methods
3. Build `ForgotPasswordForm` + `ResetPasswordForm`
4. Add routes `/forgot-password`, `/reset-password?token=`
5. Tests: form validation + API error mapping

## 5. Prompt Anti-Patterns vs Good Patterns

| ❌ Weak | ✅ Strong |
|---------|-----------|
| "Add password reset" | Spec path + folder anchor + constraints |
| Paste entire codebase | `@folder` references |
| "Make it secure" | "Rate limit per spec; no tokens in URL logs" |

## 6. Verification Prompt

```
Verify password-reset against docs/specs/password-reset.md acceptance criteria.
List any gaps. Run relevant tests.
```

## 7. Context Budget Tips

- 1 spec + 3–5 files > whole repo
- Update spec status: `draft` → `approved` → `done`
- Store recurring patterns as rules, not repeated chat instructions
