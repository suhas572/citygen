# Government User Flows

Government workflows activate after citizen core stability (Phases 33–36). Architecture supports configurable hierarchy — **not** a hardcoded single-country model.

Citizens only see simplified statuses; org complexity stays in admin/government tools.

---

## Citizen-visible status ladder (simple)

```
Reported
  → Community Verified
  → Sent to Department
  → In Progress
  → Resolved
```

(Exact labels admin-configurable; meaning stays clear.)

---

## Government Admin — setup

```
Create Organization
  → Municipalities
  → Departments
  → Zones / Wards / Jurisdictions
  → Teams
  → Officers / Supervisors
  → Map categories → departments
```

Example routing: Pothole → Roads · Garbage → Sanitation · Water leak → Water.

---

## Department Admin / Officer — intake & resolution

```
Report enters department queue (auto or assigned)
  → Claim / Assign officer
  → Triage (priority, request more info)
  → Status → In Progress
  → Internal notes (not public)
  → Optional official public update
  → Upload resolution proof
  → Resolve
  → (Optional) Reopen / Escalate
```

Every status and assignment change appends history:

- ReportStatusHistory
- ReportAssignment history

Never overwrite without audit trail.

---

## Reassignment / escalation

```
Officer blocked or wrong department
  → Reassign department/officer
  → Reason required
  → History + notify relevant parties
```

---

## Request more information

```
Officer → Request info from reporter (mediated)
  → Citizen notified (simple language)
  → Citizen responds / adds media
  → Returns to queue
```

---

## Supervisor / Executive

```
Team workload view
  → SLA / aging queues
  → Escalate stuck reports
  → Performance aggregates (no unnecessary PII)
```

---

## Transparency (later)

Public metrics: open/resolved counts, average resolution time, category/area trends, department rates — **never** private citizen data or exact verifier locations.

---

## Separation rules

| Actor | Sees |
|-------|------|
| Citizen | Simple status + official public updates |
| Officer | Queue, assignments, internal notes, proof |
| Super Admin | Full configuration + override with audit |
| Analytics Viewer | Aggregates per role |
