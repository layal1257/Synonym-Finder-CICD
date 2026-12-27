#!/bin/bash

set -e

if [ "$(git branch --show-current)" != "maryam-feature" ]; then
    echo "Wrong branch!"
    exit 1
fi

echo "Checking PHP..."
php -l index.php

echo "Adding files..."
git add index.php push-maryam.sh

echo "Creating commit..."
git commit -m "Add reverse search, clear button and input validation"

echo "Pushing to GitHub..."
git push -u origin maryam-feature

echo "Upload completed successfully!"