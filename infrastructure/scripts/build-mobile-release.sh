#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
MOBILE_DIR="$ROOT/apps/mobile"
PUBLIC_HOST="${CITYGEN_PUBLIC_HOST:-localhost}"
API_URL="https://${PUBLIC_HOST}/api/v1"

cd "$MOBILE_DIR"

echo "==> Flutter tests"
flutter test

echo "==> Release APK (API_BASE_URL=$API_URL)"
flutter build apk --release --dart-define="API_BASE_URL=${API_URL}"

echo "APK: $MOBILE_DIR/build/app/outputs/flutter-apk/app-release.apk"
