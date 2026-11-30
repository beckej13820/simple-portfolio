#!/bin/sh
# Build the installable theme zip from the last commit (uncommitted changes
# are not included). Files marked export-ignore in .gitattributes are left out.
#
#   sh bin/build-zip.sh        → simple-portfolio-<version>.zip in the theme folder
set -e
cd "$(dirname "$0")/.."
version=$(sed -n 's/^Version: *//p' style.css | tr -d '\r')
out="simple-portfolio-${version}.zip"
git archive --format=zip --prefix=simple-portfolio/ -o "$out" HEAD
echo "$out"
