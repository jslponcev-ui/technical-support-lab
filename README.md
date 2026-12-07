# Technical Support Lab

**Problem / Problema:** support tickets need consistent reproduction, classification and escalation.

Run: `python diagnose.py 503 60`. This returns availability triage and preserves the Retry-After value. Try 403, 404 and 500.

## Local WordPress practice

The optional Compose configuration starts WordPress and MariaDB on localhost only. From the repository root run `docker compose up -d`; open http://localhost:8080 and complete setup with disposable credentials. Stop with `docker compose down`. To destroy test data intentionally, use `docker compose down -v`.

The images have not been executed in this session. Do not expose the lab publicly or use the sample passwords in production. Install the free Elementor plugin yourself if desired; Elementor Pro is not supplied and requires a valid license.

| Incident | Reproduce in disposable lab | Investigate / Resolve |
| --- | --- | --- |
| 404 permalink | Change a published page slug and request the old URL | Check URL and permalink settings; use an appropriate redirect if needed |
| 503 upstream | Use the offline triage script | Inspect service health and sanitized logs; respect Retry-After and bounded retries |
| 403 access | Attempt a restricted admin operation using a non-admin test account | Verify roles and permissions; never collect passwords in tickets |
| Plugin conflict | Use a snapshot and test a plugin change | Disable the suspected plugin on staging, reproduce, restore and document |

Record expected vs actual behavior, environment, steps, sanitized logs, solution and escalation criteria. No incident is claimed resolved in a client environment.

[Portfolio](https://github.com/jslponcev-ui/engineering-portfolio).
