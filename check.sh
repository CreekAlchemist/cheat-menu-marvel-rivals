#!/bin/sh
set -eu
test -s presets.txt
grep -q . presets.txt
# 7a65-d0ca
