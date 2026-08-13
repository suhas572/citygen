#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
PUBLIC_HOST="${CITYGEN_PUBLIC_HOST:-localhost}"
BASE="https://${PUBLIC_HOST}"

pass=0
fail=0

check() {
  local name="$1"
  local url="$2"
  local expect="${3:-}"

  if response="$(curl -fsk "$url" 2>/dev/null)"; then
    if [ -n "$expect" ] && ! echo "$response" | grep -q "$expect"; then
      echo "FAIL $name (missing: $expect)"
      fail=$((fail + 1))
      return
    fi
    echo "OK   $name"
    pass=$((pass + 1))
  else
    echo "FAIL $name"
    fail=$((fail + 1))
  fi
}

echo "==> Deploy smoke tests against $BASE"

check "health" "$BASE/api/v1/health" '"status"'
check "config" "$BASE/api/v1/config" '"data"'
check "categories" "$BASE/api/v1/categories" '"data"'
check "transparency" "$BASE/api/v1/transparency/summary" '"data"'

EMAIL="smoke-$(date +%s)@citygen.local"
register_payload=$(cat <<EOF
{"name":"Smoke Test","email":"${EMAIL}","password":"password123","password_confirmation":"password123"}
EOF
)

if token="$(curl -fsk -X POST "$BASE/api/v1/auth/register" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d "$register_payload" | sed -n 's/.*"token":"\([^"]*\)".*/\1/p')" \
  && [ -n "$token" ]; then
  echo "OK   auth register"
  pass=$((pass + 1))

  if curl -fsk -H "Authorization: Bearer $token" \
    "$BASE/api/v1/reports/nearby?latitude=12.97&longitude=77.59&radius_meters=5000" \
    | grep -q '"data"'; then
    echo "OK   nearby (authenticated)"
    pass=$((pass + 1))
  else
    echo "FAIL nearby (authenticated)"
    fail=$((fail + 1))
  fi
else
  echo "FAIL auth register"
  fail=$((fail + 1))
fi

echo ""
echo "Smoke results: $pass passed, $fail failed"

if [ "$fail" -gt 0 ]; then
  exit 1
fi
