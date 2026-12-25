#!/bin/sh
# Builds the installable zip.
set -e
cd "$(dirname "$0")"
version=$(sed -n 's/.*"version": "\(.*\)".*/\1/p' manifest.json)
mkdir -p build
rm -f "build/quiet-users-$version.zip"
zip -qrX "build/quiet-users-$version.zip" manifest.json files -x '*.DS_Store'
echo "build/quiet-users-$version.zip"
