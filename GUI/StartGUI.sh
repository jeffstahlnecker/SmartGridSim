#!/bin/bash
SCRIPT_DIR="$(cd "$(dirname "$0")" && pwd)"
cd "$SCRIPT_DIR"
xterm -geometry 90x30-10+10 -T "DDOS Detection" -e "./DDOSDetection.sh" &
cd "$SCRIPT_DIR/PHPserver/"
xterm  -geometry 90x30-560+10 -T "PHP Server" -e "php -S localhost:8000" &