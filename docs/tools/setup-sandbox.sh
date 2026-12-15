#!/usr/bin/env bash
# One-time setup for a fresh Town sandbox so docs/tools/prop.py can run headless Chromium.
# Usage: bash setup-sandbox.sh   (needs internet). Installs into $HOME, no root needed.
set -e
LIBS="$HOME/libs"
python3 -c "import playwright" 2>/dev/null || pip install --quiet playwright
python3 -m playwright install chromium >/dev/null 2>&1 || python3 -m playwright install chromium
mkdir -p "$HOME/debs" "$LIBS"
cd "$HOME/debs"
for p in libatk1.0-0t64 libatk-bridge2.0-0t64 libatspi2.0-0t64 libxdamage1; do
  ls ${p}_*.deb >/dev/null 2>&1 || apt-get download "$p" >/dev/null 2>&1 || true
done
for d in *.deb; do [ -f "$d" ] && dpkg -x "$d" "$LIBS"; done
echo "export LD_LIBRARY_PATH=$LIBS/usr/lib/x86_64-linux-gnu" > "$HOME/prop-env.sh"
echo "setup done"
