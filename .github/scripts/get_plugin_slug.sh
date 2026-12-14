#!/usr/bin/env bash

set -e

BASE_SHA="$1"
HEAD_SHA="$2"

# The checkout's blobless history covers this diff, and --no-renames stops git from
# fetching blobs to detect renames.

# A push's before SHA is all zeros for a new branch and missing after a force push.
if ! git cat-file -e "$BASE_SHA^{commit}" 2>/dev/null; then
  BASE_SHA="$HEAD_SHA~1"
fi

# Get changed files in plugins subdirectories
CHANGED_FILES=$(git diff --no-renames --name-only "$BASE_SHA" "$HEAD_SHA" | grep '^plugins/[^/]\+/' || true)

if [ -z "$CHANGED_FILES" ]; then
  echo "No plugin files changed"
  echo "plugins=[]" >> "$GITHUB_OUTPUT"
  echo "has-plugins=false" >> "$GITHUB_OUTPUT"
  exit 0
fi

# Extract plugin names from both old and new paths
PLUGINS=()
for file in $CHANGED_FILES; do
  plugin=$(echo "$file" | cut -d/ -f2)
  PLUGINS+=("$plugin")
done

# Get unique plugin names
read -r -a UNIQUE_PLUGINS <<< "$(printf '%s\n' "${PLUGINS[@]}" | sort -u | tr '\n' ' ')"

# Find all valid plugins that have changes
VALID_PLUGINS=()
for plugin in "${UNIQUE_PLUGINS[@]}"; do
  if [ -d "plugins/$plugin" ]; then
    count=$(printf '%s\n' "${PLUGINS[@]}" | grep -c "^$plugin$")
    VALID_PLUGINS+=("$plugin")
    echo "Found plugin with $count changes: $plugin"
  fi
done

# Output all valid plugins as JSON array for matrix strategy
if [ ${#VALID_PLUGINS[@]} -gt 0 ]; then
  # Simple, reliable JSON array generation
  PLUGINS_JSON="["
  for i in "${!VALID_PLUGINS[@]}"; do
    if [ "$i" -eq 0 ]; then
      PLUGINS_JSON="$PLUGINS_JSON\"${VALID_PLUGINS[i]}\""
    else
      PLUGINS_JSON="$PLUGINS_JSON,\"${VALID_PLUGINS[i]}\""
    fi
  done
  PLUGINS_JSON="$PLUGINS_JSON]"
  
  echo "plugins=$PLUGINS_JSON" >> "$GITHUB_OUTPUT"
  echo "has-plugins=true" >> "$GITHUB_OUTPUT"
  
  # For backward compatibility, set slug to first plugin
  PLUGIN_SLUG="${VALID_PLUGINS[0]}"
else
  echo "plugins=[]" >> "$GITHUB_OUTPUT"
  echo "has-plugins=false" >> "$GITHUB_OUTPUT"
  PLUGIN_SLUG=""
fi

if [ -z "$PLUGIN_SLUG" ]; then
  echo "No valid plugin directory found"
  exit 0
fi

echo "slug=$PLUGIN_SLUG" >> "$GITHUB_OUTPUT"

echo "Changed files: $CHANGED_FILES"
echo "Detected plugin(s): ${UNIQUE_PLUGINS[*]}"
