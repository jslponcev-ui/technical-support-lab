"""Offline HTTP support triage. Recommendations require operator review."""
import json
import sys

def diagnose(status, retry_after=None):
    if isinstance(status, bool) or not isinstance(status, int) or not 100 <= status <= 599:
        raise ValueError("invalid HTTP status")
    if status == 503:
        return {"category":"availability","action":"Check upstream health; retry only safe requests with bounded backoff.","retry_after":retry_after}
    if status in (401,403):
        return {"category":"access","action":"Verify authentication and permissions; never request a password in a ticket."}
    if status == 404:
        return {"category":"routing","action":"Confirm URL, route, and permalink configuration."}
    if status >= 500:
        return {"category":"server","action":"Check sanitized logs and recent changes; escalate if unresolved."}
    if status >= 400:
        return {"category":"request","action":"Inspect request validation and sanitized response."}
    return {"category":"observe","action":"Verify expected behavior and capture reproduction steps."}

if __name__ == "__main__":
    print(json.dumps(diagnose(int(sys.argv[1]) if len(sys.argv)>1 else 503,sys.argv[2] if len(sys.argv)>2 else None),indent=2))
