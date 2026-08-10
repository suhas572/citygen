# Admin User Flows

Admin is a **separate responsive web application**. Authorization is always backend-enforced (RBAC + policies). Sensitive actions write **audit logs**. Prefer archive / soft-delete / deactivate over destructive delete.

---

## Super Admin — platform control

```
Admin login
  → Dashboard
  → Navigate domain modules
  → Change configuration / take action
  → Confirm when destructive / high impact
  → Audit record written
  → Citizen apps receive config on next fetch/cache refresh
```

Goal: change business rules **without** a mobile release when architecture supports it.

---

## Core admin flows

### Categories
List → Add/Edit → Configure icon, severities, media rules, lifetime, verification interval, navigation impact, department mapping → Enable/Disable/Reorder → Archive safely (history preserved).

### Reports
Search/Filter → Open detail (map + media) → Verify / Reject / Resolve / Reopen / Mark duplicate / Merge / Correct location / Change category-severity → Optional assign department/officer → Notes → Audit.

### Users
Search → View profile & history → Warn / Suspend / Ban / Restore → Role adjustments (authorized) → Reward adjustments with reason → Deletion requests.

### Navigation policies
Edit detection distance, min confidence, severity weights, safer-route thresholds, max delay/detour, alert distance/cooldown → Save → Feature consumers read config.

### Rewards
Edit XP values, levels, badges, anti-farm limits, leaderboard periods, module enable flags.

### Feature flags
Toggle Comments, Verification, Navigation, Safer Routing, XP, Badges, Leaderboard, Coins, Challenges, SOS, Polls, Adopt, Government, AI — globally or by region when supported.

### Notifications & content
Edit templates → Send announcement (global/city/area) with permission → Manage onboarding/help/FAQ/legal links.

### Roles & audit
Create custom roles → Assign permissions → Review audit log (actor, action, entity, before/after, time, context).

---

## Moderator flow

```
Moderation queue
  → Review media / comment
  → Approve / Remove / Escalate
  → Optional user warning
  → Audit
```

---

## Analytics viewer flow

Read-only dashboards and exports per permission — no mutation of reports/users/config.

---

## Safe-delete principle (flow rule)

Deleting “Pothole” category from future reporting **must not** destroy historical reports that reference it. Flow: Archive / Disable → confirm impact count → proceed.
