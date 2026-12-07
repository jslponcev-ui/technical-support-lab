# Technical Support Lab | Soporte técnico WordPress

[![Tests](https://github.com/jslponcev-ui/technical-support-lab/actions/workflows/tests.yml/badge.svg)](https://github.com/jslponcev-ui/technical-support-lab/actions/workflows/tests.yml)

Practice lab for Level 1 web support, incident reproduction, diagnostics and safe recovery. The WordPress and MariaDB containers are local and disposable.

## Run the lab
Requirements: Docker Compose, Bash and curl.

```bash
bash wordpress-demo.sh
python -m unittest discover -v
```

Open http://localhost:8080 after setup. Use disposable credentials only. The lab creates a published page and a subscriber, checks access capabilities, verifies an HTTP 404, activates a synthetic outage plugin that produces HTTP 503 and Retry-After, then deactivates it and checks restoration. It does not contact clients or production sites.

| Ticket | Reproduction and acceptance criteria |
| --- | --- |
| WP-01 | A published page responds HTTP 200; a nonexistent page returns 404 |
| WP-02 | Subscriber lacks permission to edit the published page or activate plugins |
| WP-03 | Synthetic outage plugin produces 503 and Retry-After: 60 |
| WP-04 | Deactivate the fixture plugin and verify HTTP 200 again |

See [CI logs](https://github.com/jslponcev-ui/technical-support-lab/actions) for actual execution status. A configured integration job is not proof of a successful run.

## Incident handling procedure

1. Record the symptoms, request, time, affected scope and expected behavior.
2. Reproduce using a staging instance; check HTTP status and sanitized logs.
3. Verify permissions, URLs and recent plugin or configuration changes.
4. For plugin changes, take a backup/snapshot and obtain approval before modifying production.
5. Verify recovery and record evidence; escalate if the issue remains unresolved.

## Español
Laboratorio reproducible para practicar diagnóstico de páginas inexistentes, permisos y fallos de disponibilidad. La prueba automática usa WordPress real en Docker, pero el fallo del plugin es inducido intencionadamente para practicar. No constituye experiencia laboral ni una incidencia de cliente.

Stop with `docker compose down`. The command `docker compose down -v` deletes the disposable lab database and files. Do not run it against production.

Free Elementor 4.4.2 was installed and activated in the disposable lab; CI verified an actual Elementor heading rendered through WordPress. Reproduce with `bash elementor-demo.sh` after `bash wordpress-demo.sh`. [Successful integration run](https://github.com/jslponcev-ui/technical-support-lab/actions/runs/47735801752). The script downloads the current stable free plugin; the tested version is recorded in the logs. Elementor Pro is not validated and requires a valid license. DNS, TLS, external hosting and production recovery remain outside this fixture.

[Portfolio](https://github.com/jslponcev-ui/engineering-portfolio).
