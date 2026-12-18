#!/bin/bash

set -e

echo "Adding project files..."
git add index.php db.php style.css push.sh Dockerfile

echo "Creating commit..."
git commit -m "${1:-Update Synonym Finder}"

echo "Pushing to GitHub..."
git push -u origin main

echo "Project uploaded successfully!"