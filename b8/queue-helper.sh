#!/bin/bash

# ===================================================================
# Laravel Queue Management Commands
# Dùng để quản lý queue trong development
# ===================================================================

# Colors for output
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Hàm để in tiêu đề
print_header() {
    echo -e "${YELLOW}====== $1 ======${NC}\n"
}

# Hàm để in thành công
print_success() {
    echo -e "${GREEN}✓ $1${NC}\n"
}

# Hàm để in lỗi
print_error() {
    echo -e "${RED}✗ $1${NC}\n"
}

# Command: start
if [ "$1" == "start" ]; then
    print_header "Starting Queue Worker"
    php artisan queue:work database --timeout=300 --tries=3 --verbose
fi

# Command: status
if [ "$1" == "status" ]; then
    print_header "Queue Status"
    php artisan queue:monitor
fi

# Command: failed
if [ "$1" == "failed" ]; then
    print_header "Failed Jobs"
    php artisan queue:failed
fi

# Command: retry
if [ "$1" == "retry" ]; then
    if [ -z "$2" ]; then
        print_header "Retry All Failed Jobs"
        php artisan queue:retry --all
    else
        print_header "Retry Job ID: $2"
        php artisan queue:retry "$2"
    fi
fi

# Command: forget
if [ "$1" == "forget" ]; then
    if [ -z "$2" ]; then
        print_error "Please provide job ID"
        exit 1
    fi
    print_header "Forget Job ID: $2"
    php artisan queue:forget "$2"
fi

# Command: flush
if [ "$1" == "flush" ]; then
    print_header "Flushing Queue"
    php artisan queue:flush
    print_success "Queue flushed"
fi

# Command: logs
if [ "$1" == "logs" ]; then
    print_header "Queue Logs"
    tail -f storage/logs/laravel.log | grep -i "queue\|email"
fi

# Command: stats
if [ "$1" == "stats" ]; then
    print_header "Queue Statistics"
    php artisan tinker << 'EOF'
echo "=== Queue Statistics ===\n";
echo "Total Jobs: " . DB::table('jobs')->count() . "\n";
echo "Failed Jobs: " . DB::table('failed_jobs')->count() . "\n";
echo "Total EmailLogs: " . App\Models\EmailLog::count() . "\n";
echo "Sent Emails: " . App\Models\EmailLog::sent()->count() . "\n";
echo "Failed Emails: " . App\Models\EmailLog::failed()->count() . "\n";
echo "Pending Emails: " . App\Models\EmailLog::pending()->count() . "\n";
EOF
fi

# Command: help
if [ "$1" == "help" ] || [ -z "$1" ]; then
    print_header "Queue Management Commands"
    echo "Usage: bash queue-helper.sh <command> [args]"
    echo ""
    echo "Commands:"
    echo "  start                 - Start queue worker"
    echo "  status                - Show queue status"
    echo "  failed                - Show failed jobs"
    echo "  retry <id>            - Retry failed job (or --all for all)"
    echo "  forget <id>           - Forget failed job"
    echo "  flush                 - Flush queue"
    echo "  logs                  - Show queue logs"
    echo "  stats                 - Show statistics"
    echo "  help                  - Show this help"
    echo ""
    echo "Examples:"
    echo "  bash queue-helper.sh start"
    echo "  bash queue-helper.sh status"
    echo "  bash queue-helper.sh failed"
    echo "  bash queue-helper.sh retry 1"
    echo "  bash queue-helper.sh retry --all"
    echo "  bash queue-helper.sh stats"
fi
