# 🚀 Laravel Queue + Mail - Quick Start Guide

## ✅ Prerequisites Checklist

```
[ ] PHP >= 8.1 installed
[ ] Laravel 11.x installed
[ ] Database running (MySQL/SQLite)
[ ] .env file configured
[ ] APP_KEY generated (php artisan key:generate)
[ ] Database migrations run (php artisan migrate)
```

---

## 📦 Step 1: Setup Database & Tables

### Check if tables exist:

```bash
php artisan migrate

# Verify tables created
php artisan tinker
>>> DB::table('users')->count();
>>> DB::table('jobs')->count();
>>> DB::table('email_logs')->count();
>>> DB::table('failed_jobs')->count();
```

---

## ⚙️ Step 2: Configure .env

```env
# Queue Driver (database or redis)
QUEUE_CONNECTION=database

# Mail Configuration
MAIL_MAILER=log              # Use 'log' for development, 'smtp' for production
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="Laravel Queue App"
```

---

## 🧪 Step 3: Test Queue Locally

### Terminal 1: Start Queue Worker

```bash
php artisan queue:work database --timeout=300 --tries=3 --verbose

# Output should show:
# [*] Waiting for jobs on the [default] queue...
# [*] Processing App\Jobs\SendWelcomeEmailJob (id: 1)
# [✓] Job succeeded (id: 1)
```

### Terminal 2: Register New User

```bash
# Option 1: Via Web Form
http://localhost:8000/register

# Option 2: Via Artisan Tinker
php artisan tinker

>>> $user = User::create([
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'password' => bcrypt('password123'),
]);

# Job dispatches automatically in RegisterController
# Or manually:
>>> dispatch(new App\Jobs\SendWelcomeEmailJob($user));
```

### Terminal 3: Check Results

```bash
php artisan tinker

# ✅ Check if email was sent
>>> EmailLog::where('user_id', 1)->latest()->first();

# Output:
# EmailLog {
#   id: 1,
#   user_id: 1,
#   status: "sent",  ✅ SUCCESS
#   sent_at: "2026-01-14 10:30:45",
# }

# 📊 Statistics
>>> EmailLog::sent()->count();
>>> EmailLog::failed()->count();
>>> EmailLog::pending()->count();
>>> DB::table('jobs')->count();
```

---

## 📈 Step 4: Bulk Email Test

```bash
php artisan tinker

# Create 10 test users
>>> User::factory(10)->create();

# Or create and dispatch jobs
>>> User::factory(10)->create()->each(fn($u) =>
    dispatch(new App\Jobs\SendWelcomeEmailJob($u))
);

# Monitor progress
>>> EmailLog::count();          # Total
>>> EmailLog::sent()->count();  # Success
>>> EmailLog::failed()->count(); # Failed

# Watch in terminal 1 (queue:work) as jobs are processed
```

---

## 🔍 Step 5: Monitoring

### Check Queue Status

```bash
# View pending jobs
php artisan queue:monitor

# View failed jobs
php artisan queue:failed

# View logs
tail -f storage/logs/laravel.log

# View email logs
php artisan tinker
>>> EmailLog::latest()->get();
```

---

## 🐛 Step 6: Debugging

### If jobs not running:

```bash
# 1. Check QUEUE_CONNECTION
grep QUEUE_CONNECTION .env

# 2. Check if queue:work is running
ps aux | grep "queue:work"

# 3. Check jobs table
php artisan tinker
>>> DB::table('jobs')->count();  # Should > 0

# 4. View errors in log
tail -f storage/logs/laravel.log
```

### If emails not sending:

```bash
# 1. Check MAIL_MAILER
grep MAIL_MAILER .env

# 2. If MAIL_MAILER=log, check log file
cat storage/logs/laravel.log

# 3. Check email_logs table
php artisan tinker
>>> EmailLog::latest()->first();

# 4. View error_message
>>> EmailLog::failed()->first()->error_message;
```

---

## 🚀 Step 7: Production Deployment

### Setup Supervisor (Linux/macOS)

```bash
# Install supervisor
sudo apt-get install supervisor

# Create config
sudo nano /etc/supervisor/conf.d/laravel-queue.conf
```

**Paste this:**

```ini
[program:laravel-queue]
process_name=%(program_name)s_%(process_num)02d
command=php /home/deploy/b8/artisan queue:work database \
    --timeout=300 \
    --tries=3 \
    --max-jobs=1000
autostart=true
autorestart=true
numprocs=4
user=www-data
```

**Then:**

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start laravel-queue:*
```

---

## 💡 Common Commands Cheatsheet

| Command                                  | Purpose               |
| ---------------------------------------- | --------------------- |
| `php artisan queue:work`                 | Start queue worker    |
| `php artisan queue:work --timeout=300`   | With timeout          |
| `php artisan queue:monitor`              | Show queue status     |
| `php artisan queue:failed`               | List failed jobs      |
| `php artisan queue:retry --all`          | Retry all failed jobs |
| `php artisan queue:flush`                | Clear all jobs        |
| `php artisan tinker`                     | Interactive shell     |
| `php artisan queue:work --verbose`       | Verbose output        |
| `php artisan queue:work --max-jobs=100`  | Stop after 100 jobs   |
| `php artisan queue:work --max-time=3600` | Stop after 1 hour     |

---

## 📚 File Structure

```
b8/
├── app/
│   ├── Jobs/
│   │   └── SendWelcomeEmailJob.php          ⭐ Job class
│   ├── Mail/
│   │   └── WelcomeEmail.php                 ⭐ Mail template
│   ├── Models/
│   │   ├── User.php
│   │   └── EmailLog.php                     ⭐ Tracking model
│   ├── Http/Controllers/Auth/
│   │   └── RegisterController.php           ⭐ Dispatch job here
├── config/
│   ├── queue.php                            ⭐ Queue config
│   └── mail.php                             ⭐ Mail config
├── database/
│   ├── migrations/
│   │   ├── *_create_users_table.php
│   │   ├── *_create_jobs_table.php          ⭐ Queue storage
│   │   ├── *_create_failed_jobs_table.php   ⭐ Failed jobs
│   │   └── *_create_email_logs_table.php    ⭐ Tracking
├── resources/views/
│   ├── auth/
│   │   └── register.blade.php               ⭐ Register form
│   └── emails/
│       └── welcome.blade.php                ⭐ Email template
├── .env                                     ⭐ Configuration
├── database.sql                             ⭐ SQL schema
├── QUEUE_IMPLEMENTATION_GUIDE.md            ⭐ Detailed guide
├── QUEUE_EXAMPLES.md                        ⭐ Practical examples
├── QUEUE_QUICK_START.md                     ⭐ This file
├── queue-helper.sh                          ⭐ Bash script
└── queue-helper.bat                         ⭐ Windows batch
```

---

## 🎯 Success Indicators

✅ **Working correctly when:**

-   Job dispatches from RegisterController
-   Queue worker picks up job (see in queue:work output)
-   Email log created with status "sent"
-   sent_at timestamp is set
-   No errors in storage/logs/laravel.log

❌ **Not working if:**

-   status stays "pending"
-   status shows "failed" with error message
-   queue:work shows no jobs
-   0 jobs in email_logs table

---

## 📞 Support Resources

-   **Laravel Queue Docs:** https://laravel.com/docs/11.x/queues
-   **Laravel Mail Docs:** https://laravel.com/docs/11.x/mail
-   **This Project Guide:** See QUEUE_IMPLEMENTATION_GUIDE.md
-   **Examples:** See QUEUE_EXAMPLES.md

---

## ⏱️ Typical Flow

```
1. User submits registration form (10 seconds)
   ↓
2. RegisterController validates & creates user (1 second)
   ↓
3. Job dispatches to queue (instantly)
   ↓
4. User logged in & redirected to home (1 second)
   ↓
5. Total response time: ~12 seconds (user never waits for email)
   ↓
6. Meanwhile, queue:work picks up job (background)
   ↓
7. Email sends asynchronously (no timeout issues)
   ↓
8. EmailLog updated with status & timestamp
```

**Without Queue (synchronous):**

-   Register button → wait 5-30 seconds → email sends → redirect
-   ❌ Timeout if SMTP slow, user sees delay

**With Queue (asynchronous):**

-   Register button → instantly redirects (job queued) → email sends in background
-   ✅ Fast user experience, no timeout issues

---

## 🔑 Key Concepts

| Concept        | Meaning                                       |
| -------------- | --------------------------------------------- |
| **Job**        | Class that handles work (SendWelcomeEmailJob) |
| **Queue**      | Storage for jobs (database, redis, sqs, etc)  |
| **Worker**     | Process that executes jobs (queue:work)       |
| **Dispatch**   | Push job into queue                           |
| **Retry**      | Attempt job again if failed                   |
| **Timeout**    | Max time for job to complete                  |
| **Backoff**    | Delay before retry                            |
| **Failed Job** | Job that exceeded max retries                 |
| **EmailLog**   | Record of email send attempt                  |

---

## 🎓 What You've Learned

✅ Queue concepts & architecture  
✅ Job classes & handlers  
✅ Database job storage  
✅ Email logging & tracking  
✅ Retry mechanisms  
✅ Error handling  
✅ Production deployment  
✅ Monitoring & debugging

---

**Status:** ✅ Ready to Use  
**Last Updated:** 2026-01-14  
**Version:** 1.0
