#!/bin/bash
set -e

SCRIPT_DIR="$(cd "$(dirname "$0")" && pwd)"
cd "$SCRIPT_DIR"

echo "========================================"
echo " SmartGridSim Setup"
echo "========================================"

# Check for root
if [ "$EUID" -ne 0 ]; then
    echo "This script must be run as root (sudo ./setup.sh)"
    exit 1
fi

# Detect distro
if [ -f /etc/os-release ]; then
    . /etc/os-release
    DISTRO="$ID"
else
    echo "Cannot detect distribution. This script supports Ubuntu/Debian."
    exit 1
fi

if [[ "$DISTRO" != "ubuntu" && "$DISTRO" != "debian" ]]; then
    echo "Unsupported distribution: $DISTRO. This script supports Ubuntu/Debian."
    exit 1
fi

echo "[1/6] Installing system dependencies..."
apt-get update -qq
apt-get install -y -qq \
    mininet \
    openvswitch-switch \
    xterm \
    php-cli \
    php-sqlite3 \
    sqlite3 \
    hping3 \
    unzip \
    bc \
    libgtk-3-dev \
    libsqlite3-dev \
    build-essential \
    pkg-config \
    net-tools

echo "[2/6] Starting Open vSwitch service..."
systemctl enable openvswitch-switch
systemctl start openvswitch-switch

echo "[3/6] Extracting communication libraries..."
if [ -f "$SCRIPT_DIR/comlib_dps.zip" ] && [ ! -d "$SCRIPT_DIR/comlib_dps" ]; then
    unzip -q "$SCRIPT_DIR/comlib_dps.zip" -d "$SCRIPT_DIR/"
    echo "  Extracted comlib_dps"
else
    echo "  comlib_dps already extracted or zip not found, skipping"
fi

if [ -f "$SCRIPT_DIR/comlib_dss.zip" ] && [ ! -d "$SCRIPT_DIR/comlib_dss" ]; then
    unzip -q "$SCRIPT_DIR/comlib_dss.zip" -d "$SCRIPT_DIR/"
    echo "  Extracted comlib_dss"
else
    echo "  comlib_dss already extracted or zip not found, skipping"
fi

echo "[4/6] Building GUI application..."
cd "$SCRIPT_DIR/GUI/Application"
if command -v pkg-config &> /dev/null && pkg-config --exists gtk+-3.0; then
    make clean 2>/dev/null || true
    make
    echo "  GUI built successfully"
else
    echo "  GTK3 not available, skipping GUI build"
fi

echo "[5/6] Initializing database..."
cd "$SCRIPT_DIR"
bash GUI/initDatabase.sh

echo "[6/6] Setting permissions on scripts..."
chmod +x "$SCRIPT_DIR/StartSGTopology.sh"
chmod +x "$SCRIPT_DIR/StartDSSTopology.sh"
chmod +x "$SCRIPT_DIR/GUI/StartGUI.sh"
chmod +x "$SCRIPT_DIR/GUI/DDOSDetection.sh"
chmod +x "$SCRIPT_DIR/GUI/PHPserver/topology/connect_DSS1.sh"
chmod +x "$SCRIPT_DIR/GUI/PHPserver/topology/connect_DSS2.sh"
chmod +x "$SCRIPT_DIR/GUI/PHPserver/topology/disconnect_DSS1.sh"
chmod +x "$SCRIPT_DIR/GUI/PHPserver/topology/disconnect_DSS2.sh"

echo ""
echo "========================================"
echo " Setup complete!"
echo "========================================"
echo ""
echo " To run the simulation:"
echo "   sudo ./StartSGTopology.sh"
echo ""
echo " To start the SCADA web GUI:"
echo "   ./GUI/StartGUI.sh"
echo "   Then open http://localhost:8000"
echo ""
echo " Inside Mininet, type 'help' to see"
echo " available sgsim_ commands."
echo "========================================"
