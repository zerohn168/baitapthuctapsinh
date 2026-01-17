# Laravel Queue + Mail - Environment Configuration Guide

## 📝 Complete .env Configuration

### Copy-paste ready configurations for different environments

---

## 🔧 Development Environment (.env)

```env
# ====== APPLICATION ======
APP_NAME="Laravel Queue App"
APP_ENV=local
APP_KEY=base64:RBfjmQ6LxL6h5xW8TjdF6tf+jUpsA4LJ56WeWPK1o/Y=
APP_DEBUG=true
APP_URL=http://localhost:8000

# ====== DATABASE (SQLite - Recommended for Dev) ======
DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel
# DB_USERNAME=root
# DB_PASSWORD=

# Or MySQL if preferred:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel_queue
# DB_USERNAME=root
# DB_PASSWORD=

# ====== SESSION ======
SESSION_DRIVER=database
SESSION_LIFETIME=120

# ====== CACHE ======
CACHE_STORE=database
# CACHE_STORE=redis  (if Redis available)

# ====== QUEUE ⭐ IMPORTANT ======
QUEUE_CONNECTION=database
# QUEUE_CONNECTION=redis  (alternative for high performance)

# Queue Database Settings
DB_QUEUE_CONNECTION=sqlite  # or 'mysql' if using MySQL
DB_QUEUE_TABLE=jobs
DB_QUEUE=default
DB_QUEUE_RETRY_AFTER=90

# Queue Redis Settings (if using Redis)
# REDIS_QUEUE_CONNECTION=default
# REDIS_QUEUE=default
# REDIS_QUEUE_RETRY_AFTER=90

# ====== REDIS ======
REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# ====== MAIL ⭐ IMPORTANT ======
# For Development: Use 'log' to see emails in laravel.log
MAIL_MAILER=log
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="Laravel Queue App"

# For Testing SMTP (using Mailtrap or similar):
# MAIL_MAILER=smtp
# MAIL_SCHEME=tls
# MAIL_HOST=smtp.mailtrap.io
# MAIL_PORT=587
# MAIL_USERNAME=your_mailtrap_username
# MAIL_PASSWORD=your_mailtrap_password
# MAIL_FROM_ADDRESS="noreply@example.com"
# MAIL_FROM_NAME="${APP_NAME}"

# ====== LOGGING ======
LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=debug

# ====== OTHER ======
BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
VITE_APP_NAME="${APP_NAME}"
```

---

## 🌐 Staging Environment (.env.staging)

```env
# ====== APPLICATION ======
APP_NAME="Laravel Queue App"
APP_ENV=staging
APP_KEY=base64:RBfjmQ6LxL6h5xW8TjdF6tf+jUpsA4LJ56WeWPK1o/Y=
APP_DEBUG=true
APP_URL=https://staging.example.com

# ====== DATABASE (MySQL) ======
DB_CONNECTION=mysql
DB_HOST=staging-db.example.com
DB_PORT=3306
DB_DATABASE=laravel_queue_staging
DB_USERNAME=deploy_user
DB_PASSWORD=secure_password_here

# ====== SESSION ======
SESSION_DRIVER=database
SESSION_LIFETIME=120

# ====== CACHE ======
CACHE_STORE=redis
CACHE_PREFIX=laravel_staging

# ====== QUEUE ⭐ IMPORTANT ======
QUEUE_CONNECTION=redis
# Use Redis for better performance in staging

# Queue Redis Settings
REDIS_QUEUE_CONNECTION=default
REDIS_QUEUE=default
REDIS_QUEUE_RETRY_AFTER=90

# ====== REDIS ======
REDIS_CLIENT=phpredis
REDIS_HOST=redis.staging.internal
REDIS_PASSWORD=redis_staging_password
REDIS_PORT=6379

# ====== MAIL (Staging - Use Test Service) ======
MAIL_MAILER=smtp
MAIL_SCHEME=tls
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=587
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_FROM_ADDRESS="noreply@staging.example.com"
MAIL_FROM_NAME="Staging App"

# ====== LOGGING ======
LOG_CHANNEL=stack
LOG_STACK=daily
LOG_LEVEL=info

# ====== AWS (Optional) ======
AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1

# ====== OTHER ======
BROADCAST_CONNECTION=redis
FILESYSTEM_DISK=s3
VITE_APP_NAME="${APP_NAME}"
```

---

## 🚀 Production Environment (.env.production)

```env
# ====== APPLICATION ======
APP_NAME="Laravel Queue App"
APP_ENV=production
APP_KEY=base64:YOUR_PRODUCTION_KEY_HERE
APP_DEBUG=false
APP_URL=https://example.com

# ====== DATABASE (MySQL - Production) ======
DB_CONNECTION=mysql
DB_HOST=prod-db-cluster.rds.amazonaws.com
DB_PORT=3306
DB_DATABASE=laravel_queue_prod
DB_USERNAME=prod_db_user
DB_PASSWORD=VERY_SECURE_PASSWORD_HERE

# Connection Pool
DB_POOL_MIN=5
DB_POOL_MAX=15

# ====== SESSION ======
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_SECURE_COOKIES=true

# ====== CACHE ======
CACHE_STORE=redis
CACHE_PREFIX=laravel_prod
CACHE_TTL=3600

# ====== QUEUE ⭐ CRITICAL ======
# Production: Must use Redis for reliability and performance
QUEUE_CONNECTION=redis

# Queue Redis Settings (Use external Redis service)
REDIS_QUEUE_CONNECTION=default
REDIS_QUEUE=default
REDIS_QUEUE_RETRY_AFTER=90

# ====== REDIS (External Service) ======
REDIS_CLIENT=phpredis
REDIS_HOST=redis.prod.internal
REDIS_PASSWORD=STRONG_REDIS_PASSWORD
REDIS_PORT=6379
REDIS_SSL=true

# ====== MAIL (Production - Real SMTP) ======
MAIL_MAILER=smtp
MAIL_SCHEME=tls
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=SG.YOUR_SENDGRID_API_KEY_HERE
MAIL_FROM_ADDRESS="noreply@example.com"
MAIL_FROM_NAME="Your Company"

# Alternative: Amazon SES
# MAIL_MAILER=ses
# AWS_ACCESS_KEY_ID=your_key_id
# AWS_SECRET_ACCESS_KEY=your_secret_key
# AWS_DEFAULT_REGION=us-east-1

# ====== LOGGING ======
LOG_CHANNEL=stack
LOG_STACK=daily
LOG_LEVEL=warning
LOG_DEPRECATIONS_CHANNEL=null

# Sentry Integration (Error Tracking)
SENTRY_LARAVEL_DSN=https://your_sentry_dsn@sentry.io/your_project_id

# ====== AWS (S3 for Files) ======
AWS_ACCESS_KEY_ID=your_aws_access_key
AWS_SECRET_ACCESS_KEY=your_aws_secret_key
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=your-production-bucket
AWS_USE_PATH_STYLE_ENDPOINT=false

# ====== BROADCAST ======
BROADCAST_CONNECTION=redis

# ====== FILESYSTEM ======
FILESYSTEM_DISK=s3

# ====== SECURITY ======
VITE_APP_NAME="${APP_NAME}"

# ====== NEW RELIC MONITORING (Optional) ======
NEW_RELIC_ENABLED=true
NEW_RELIC_LICENSE_KEY=your_new_relic_key
```

---

## 🔄 Environment Comparison

| Setting          | Development | Staging     | Production     |
| ---------------- | ----------- | ----------- | -------------- |
| APP_DEBUG        | true        | true        | false          |
| QUEUE_CONNECTION | database    | redis       | redis          |
| MAIL_MAILER      | log         | smtp (test) | smtp (real)    |
| CACHE_STORE      | database    | redis       | redis          |
| LOG_LEVEL        | debug       | info        | warning        |
| DATABASE         | SQLite      | MySQL       | MySQL (RDS)    |
| SESSION          | database    | database    | database/redis |

---

## 🔐 Security Best Practices

### ✅ DO:

```env
# Use strong passwords
DB_PASSWORD=cN9$kL@mP2xQwEr5t!yU8aS3dF6gH7jK

# Use environment variables for secrets
MAIL_PASSWORD=${MAIL_PASSWORD_FROM_VAULT}

# Hide sensitive values from logs
APP_DEBUG=false  (in production)

# Use HTTPS URLs
APP_URL=https://example.com

# Secure cookies
SESSION_SECURE_COOKIES=true
```

### ❌ DON'T:

```env
# DON'T hardcode sensitive values
MAIL_PASSWORD=mypassword123

# DON'T commit .env to git
# DON'T use same key for multiple environments
# DON'T enable debug in production
APP_DEBUG=true
```

---

## 📝 Configuration Checklist

### Before Development:

-   [ ] Copy `.env.example` to `.env`
-   [ ] Run `php artisan key:generate`
-   [ ] Set `QUEUE_CONNECTION=database`
-   [ ] Set `MAIL_MAILER=log`
-   [ ] Run migrations: `php artisan migrate`
-   [ ] Test with `php artisan queue:work`

### Before Staging:

-   [ ] Create `.env.staging`
-   [ ] Setup Redis server
-   [ ] Setup test SMTP (Mailtrap)
-   [ ] Run migrations on staging DB
-   [ ] Test job dispatch and retry

### Before Production:

-   [ ] Create `.env.production`
-   [ ] Use strong passwords (32+ chars)
-   [ ] Setup Redis cluster
-   [ ] Setup real SMTP (SendGrid/SES)
-   [ ] Setup Supervisor for queue:work
-   [ ] Enable error tracking (Sentry)
-   [ ] Setup monitoring (New Relic)
-   [ ] Test complete workflow
-   [ ] Verify backup strategy

---

## 🚨 Common Mistakes

### ❌ Mistake 1: Wrong QUEUE_CONNECTION

```env
# ❌ WRONG - Will process synchronously
QUEUE_CONNECTION=sync

# ✅ CORRECT - Will use queue
QUEUE_CONNECTION=database
```

### ❌ Mistake 2: MAIL_MAILER=log in Production

```env
# ❌ WRONG - Emails logged, not sent
MAIL_MAILER=log

# ✅ CORRECT - Emails actually sent
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
```

### ❌ Mistake 3: No Queue Worker Running

```bash
# ❌ WRONG - Jobs queue but never execute
php artisan serve
# (forgot to run php artisan queue:work)

# ✅ CORRECT - 2 terminals
# Terminal 1:
php artisan serve

# Terminal 2:
php artisan queue:work
```

### ❌ Mistake 4: Mismatch Database Connections

```env
# ❌ WRONG - Queue uses different DB than app
DB_CONNECTION=mysql
DB_QUEUE_CONNECTION=pgsql

# ✅ CORRECT - Same connection
DB_CONNECTION=mysql
DB_QUEUE_CONNECTION=mysql
```

---

## 🔧 Mail Service Providers

### Option 1: Mailtrap (Recommended for Testing)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=587
MAIL_USERNAME=your_mailtrap_user
MAIL_PASSWORD=your_mailtrap_password
# Free, perfect for development/staging
```

### Option 2: SendGrid (Production)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=SG.YOUR_API_KEY
# Reliable, good for production
```

### Option 3: Amazon SES (Production)

```env
MAIL_MAILER=ses
AWS_ACCESS_KEY_ID=your_key
AWS_SECRET_ACCESS_KEY=your_secret
AWS_DEFAULT_REGION=us-east-1
# Scalable, cheap at volume
```

### Option 4: Custom SMTP Server

```env
MAIL_MAILER=smtp
MAIL_HOST=mail.yourdomain.com
MAIL_PORT=587
MAIL_USERNAME=noreply@yourdomain.com
MAIL_PASSWORD=your_smtp_password
# Full control, requires server
```

---

## 🔄 Queue Driver Comparison

### Database Queue

```env
QUEUE_CONNECTION=database
DB_QUEUE_TABLE=jobs
DB_QUEUE=default
DB_QUEUE_RETRY_AFTER=90
```

-   ✅ No extra setup needed
-   ✅ Uses existing database
-   ❌ Slower at scale
-   Best for: Small/medium apps

### Redis Queue

```env
QUEUE_CONNECTION=redis
REDIS_QUEUE_CONNECTION=default
REDIS_QUEUE=default
REDIS_QUEUE_RETRY_AFTER=90
```

-   ✅ Very fast
-   ✅ Scales well
-   ✅ In-memory, low latency
-   ❌ Requires Redis server
-   Best for: High-traffic apps

### Sync (Testing Only)

```env
QUEUE_CONNECTION=sync
```

-   ✅ No setup needed
-   ❌ Blocks user during execution
-   ❌ Can timeout
-   Only for: Local testing

---

## 📦 Queue Worker Configuration

### Basic

```bash
php artisan queue:work
```

### Production Ready

```bash
php artisan queue:work database \
    --timeout=300 \
    --tries=3 \
    --max-jobs=1000 \
    --max-time=3600
```

**Flags Explained:**

-   `--timeout=300` → Max 5 minutes per job
-   `--tries=3` → Retry 3 times on failure
-   `--max-jobs=1000` → Stop after 1000 jobs (restart)
-   `--max-time=3600` → Stop after 1 hour (restart)

---

## 💾 Sample .env.example

```env
APP_NAME="Laravel Queue App"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel
# DB_USERNAME=root
# DB_PASSWORD=

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
MAIL_MAILER=log
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

LOG_CHANNEL=stack
LOG_LEVEL=debug
BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
VITE_APP_NAME="${APP_NAME}"
```

---

## ✅ Setup Verification

### Check Configuration

```bash
php artisan config:show queue
php artisan config:show mail
```

### Verify Connections

```bash
php artisan tinker

# Database
>>> DB::connection()->getPdo();
>>> DB::table('jobs')->count();

# Cache
>>> Cache::put('test', 'value', 1);
>>> Cache::get('test');

# Mail
>>> Mail::driver();
```

---

## 📚 References

-   [Laravel Config](https://laravel.com/docs/11.x/configuration)
-   [Queue Configuration](https://laravel.com/docs/11.x/queues#configuration)
-   [Mail Configuration](https://laravel.com/docs/11.x/mail#configuration-and-setup)
-   [Database Configuration](https://laravel.com/docs/11.x/database#configuration)

---

**Last Updated:** 2026-01-14  
**Status:** ✅ Ready to Use
