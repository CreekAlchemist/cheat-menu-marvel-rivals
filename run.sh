#!/bin/sh
set -eu
while IFS= read -r line; do
  printf '%s\n' "$line"
done < presets.txt
# 5sjm-d909
