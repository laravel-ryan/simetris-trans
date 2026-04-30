#!/bin/bash
# Cleanup old session files
# Run this with cron: 0 3 * * * /path/to/cleanup_sessions.sh

SESSION_DIR=$(php -r "echo sys_get_temp_dir() . '/ci_sessions';")

if [ -d "$SESSION_DIR" ]; then
    # Delete files older than 24 hours (86400 seconds)
    find "$SESSION_DIR" -type f -name "ci_session*" -mtime +1 -delete
    
    # Count remaining files
    REMAINING=$(find "$SESSION_DIR" -type f -name "ci_session*" | wc -l)
    echo "$(date): Cleaned old sessions. Remaining: $REMAINING files"
else
    echo "$(date): Session directory not found: $SESSION_DIR"
fi
