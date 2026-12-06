
# Laravel Queue Worker Setup

This project uses Laravel queues to process background jobs, particularly SSLCOMMERZ payment verification.

Queued jobs do not execute automatically unless a queue worker is running. This document explains how to configure queue processing in:

1. Local Ubuntu development environment using Supervisor.
2. Production shared hosting using cPanel Cron Jobs.

> **Production rule:** Do not keep starting `php artisan queue:work` manually from a
> terminal. Configure Supervisor on a VPS, or a cPanel Cron Job on shared hosting.
> The worker must be running continuously (or periodically on cPanel) for order,
> payment, courier, email, and push-notification jobs to execute.

---

## 1. Queue Configuration

### Queue worker command

The project uses the following queue worker command:

```bash
php artisan queue:work --queue=payments,default --sleep=3 --tries=4 --timeout=30
```

Explanation:

| Option | Description |
|---|---|
| `--queue=payments,default` | Process payment jobs before default jobs |
| `--sleep=3` | Wait 3 seconds when no jobs are available |
| `--tries=4` | Retry failed jobs up to 4 times |
| `--timeout=30` | Maximum execution time for a job |

### Configure retry_after

Open `config/queue.php` and check the database queue configuration.

```php
'database' => [
    'driver' => 'database',
    'connection' => env('DB_QUEUE_CONNECTION'),
    'table' => env('DB_QUEUE_TABLE', 'jobs'),
    'queue' => env('DB_QUEUE', 'default'),
    'retry_after' => 90,
    'after_commit' => false,
],
```

**Important:** `retry_after` should be greater than the worker's `--timeout` value.

For example:

- Worker timeout: 30 seconds.
- Retry after: 90 seconds.

This helps prevent a job from being released back to the queue while its previous execution may still be running.

### Environment configuration

For a database-backed queue, configure `.env`:

```env
QUEUE_CONNECTION=database
```

Ensure the queue tables exist:

```bash
php artisan make:queue-table
php artisan migrate
```

If your project already has the `jobs` and `failed_jobs` tables, you do not need to create them again.

---

# 2. Local Ubuntu Setup — Supervisor

Supervisor keeps Laravel queue workers running in the background.

It automatically restarts workers if they stop unexpectedly and starts them when Ubuntu boots.

### Step 1: Install Supervisor

```bash
sudo apt update
sudo apt install supervisor -y

sudo systemctl enable supervisor
sudo systemctl start supervisor
```

### Step 2: Find the PHP executable

```bash
which php
```

Example output:

```text
/usr/bin/php
```

Use the actual PHP path returned by your system.

### Step 3: Create Supervisor configuration

```bash
sudo nano /etc/supervisor/conf.d/ilabs-ecommerce-worker.conf
```

Add the following configuration:

```ini
[program:ilabs-ecommerce-worker]
process_name=%(program_name)s_%(process_num)02d

directory=/home/eshrak/Programming/ilabs360/ilabs-ecommerce/ecommerce-engine

command=/usr/bin/php artisan queue:work --queue=payments,default --sleep=3 --tries=4 --timeout=30

autostart=true
autorestart=true

user=eshrak
numprocs=1

redirect_stderr=true
stdout_logfile=/var/log/ilabs-ecommerce-worker.log
stdout_logfile_maxbytes=10MB
stdout_logfile_backups=5

stopwaitsecs=60
stopasgroup=true
killasgroup=true
```

**Note:** Update the project directory, PHP executable and Linux username if they differ on another machine.

### Step 4: Activate the worker

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start ilabs-ecommerce-worker:*
```

Check the status:

```bash
sudo supervisorctl status
```

Expected output should show:

```text
ilabs-ecommerce-worker:ilabs-ecommerce-worker_00 RUNNING
```

### Step 5: Useful Supervisor commands

Check worker status:

```bash
sudo supervisorctl status
```

Restart worker:

```bash
sudo supervisorctl restart ilabs-ecommerce-worker:*
```

Stop worker:

```bash
sudo supervisorctl stop ilabs-ecommerce-worker:*
```

View worker logs:

```bash
sudo tail -f /var/log/ilabs-ecommerce-worker.log
```

Restart Laravel workers after deployment:

```bash
php artisan queue:restart
```

### How local Supervisor works

- Closing the terminal does not stop the worker.
- Restarting Ubuntu automatically starts the worker.
- New queued jobs are processed automatically.
- Shutting down the computer stops the worker until the next boot.

---

# 3. Production Shared Hosting — cPanel Cron Job

Most shared-hosting providers do not allow Supervisor or permanently running background processes.

In that situation, use a cPanel Cron Job to periodically start Laravel's queue worker.

The `--stop-when-empty` option tells Laravel to process available jobs and exit when the queue becomes empty.

This is useful for shared hosting because the worker does not need to run permanently.

### Step 1: Find your project directory

Your Laravel project should be located in a directory accessible to your hosting account.

Example:

```text
/home/USERNAME/public_html/ecommerce-engine
```

Your actual directory may be different.

You can find the path through cPanel File Manager or SSH.

### Step 2: Find the PHP CLI executable

If SSH is available, run:

```bash
which php
php -v
```

On cPanel servers, PHP CLI may use a path similar to:

```text
/opt/cpanel/ea-php85/root/usr/bin/php
```

The actual path depends on your hosting provider and selected PHP version.

**Important:** Use the PHP CLI version compatible with your Laravel project's PHP requirements.

### Step 3: Test the queue worker manually

Navigate to your Laravel project directory:

```bash
cd /home/USERNAME/public_html/ecommerce-engine
```

Run:

```bash
/opt/cpanel/ea-php85/root/usr/bin/php artisan queue:work database --queue=payments,default --sleep=3 --tries=4 --timeout=30 --stop-when-empty
```

Replace the PHP executable path and project directory with your actual values.

If the command completes successfully, Laravel should process available jobs and exit when the queue is empty.

### Step 4: Configure a cPanel Cron Job

Open:

```text
cPanel → Advanced → Cron Jobs
```

Create a Cron Job with this schedule:

```text
Minute:  */1
Hour:    *
Day:     *
Month:   *
Weekday: *
```

This executes the queue worker once every minute.

Use the following command:

```bash
cd /home/USERNAME/public_html/ecommerce-engine && /opt/cpanel/ea-php85/root/usr/bin/php artisan queue:work database --queue=payments,default --sleep=3 --tries=4 --timeout=30 --stop-when-empty
```

Replace:

- `USERNAME` with your hosting account username.
- Project path with your actual Laravel project path.
- PHP executable path with the PHP CLI path provided by your hosting provider.

### Step 5: Prevent overlapping Cron Jobs

If your hosting provider supports the Linux `flock` command, use it to prevent multiple queue workers from running simultaneously.

Example:

```bash
/usr/bin/flock -n /tmp/ilabs-ecommerce-queue.lock sh -c 'cd /home/USERNAME/public_html/ecommerce-engine && /opt/cpanel/ea-php85/root/usr/bin/php artisan queue:work database --queue=payments,default --sleep=3 --tries=4 --timeout=30 --stop-when-empty'
```

Check the availability of `flock`:

```bash
which flock
```

If unavailable, ask your hosting provider whether Cron Job overlap protection is supported.

### Important shared-hosting considerations

- Cron Jobs usually execute at one-minute intervals, so jobs may not start immediately.
- A job already being processed can continue after the Cron Job starts.
- Hosting providers may impose execution-time limits.
- Some providers restrict long-running PHP CLI processes.
- Confirm that the host allows Laravel Artisan commands through Cron Jobs.
- For faster payment processing and reliable background execution, a VPS with Supervisor or a managed queue worker is preferable.

---

# 4. Queue Monitoring and Troubleshooting

### Check failed jobs

```bash
php artisan queue:failed
```

### Retry failed jobs

```bash
php artisan queue:retry all
```

### Clear failed jobs

```bash
php artisan queue:flush
```

**Warning:** `queue:flush` permanently deletes all failed-job records. Use it only when you intend to clear them.

### Restart workers

```bash
php artisan queue:restart
```

This signals existing workers to exit gracefully after their current job. A process manager such as Supervisor should restart them automatically.

### Check queue tables

For a database queue, check these tables:

| Table | Purpose |
|---|---|
| `jobs` | Stores pending queued jobs |
| `failed_jobs` | Stores jobs that permanently failed |
| `job_batches` | Stores batch information, if batching is used |

### Common problems

| Problem | Possible solution |
|---|---|
| Jobs remain pending | Check whether a queue worker or Cron Job is running |
| Jobs appear in `failed_jobs` | Inspect the exception using `queue:failed` |
| Worker cannot find Artisan | Check the project directory |
| PHP version mismatch | Use the correct PHP CLI executable |
| Payment verification does not run | Check the `payments` queue and worker configuration |
| Cron Job does not execute | Check cPanel Cron Job logs and hosting restrictions |
| Jobs execute more than once | Check `retry_after`, timeout and job idempotency |

---

# 5. Production Recommendation

| Environment | Recommended solution |
|---|---|
| Local Ubuntu | Supervisor |
| Ubuntu VPS | Supervisor |
| Dedicated server | Supervisor |
| cPanel shared hosting | Cron Job with `--stop-when-empty` |
| Managed Laravel hosting | Provider-supported queue worker |

**For SSLCOMMERZ payment verification:**

The payment verification job should run automatically after an IPN or callback dispatches it.

Do not depend on a customer keeping their browser open or waiting on the payment success page.

The gateway validation service must verify the transaction with SSLCOMMERZ before the order is marked as paid.

A queued job that has not yet been processed must remain pending until a worker picks it up.

---

# 6. Security Notes

## Admin queue monitor

The Filament admin panel has two read-only pages under **System Settings**:

- **Pending Queue Jobs** shows jobs waiting in the database queue.
- **Failed Queue Jobs** shows the exception and time for jobs that exhausted retries.

The Pending Queue Jobs page also has:

- **Process Queue Now:** runs a temporary worker for up to 20 seconds and exits when
  the queue is empty. This is a troubleshooting/manual-processing tool, not a
  replacement for Supervisor or cPanel.
- **Signal Worker Restart:** sends Laravel's graceful `queue:restart` signal to
  workers already running under Supervisor or another process manager.

The admin page cannot safely create a permanent background process from a browser
request. Use Supervisor or cPanel for the permanent worker.

## Deployment checklist

1. Set `QUEUE_CONNECTION=database` in `.env`.
2. Run `php artisan migrate --force` so the queue tables exist.
3. Configure Supervisor or cPanel Cron Jobs from this document.
4. Confirm the worker with `php artisan queue:work --stop-when-empty`.
5. Run `php artisan queue:restart` after each deployment.
6. Check `php artisan queue:failed` and the worker log when a job does not complete.

- Never expose `.env` or payment credentials publicly.
- Never place store credentials directly inside Cron Job commands.
- Do not trust browser success callbacks as proof of payment.
- Verify transactions directly with SSLCOMMERZ.
- Keep queue workers and application code updated.
- Use HTTPS for production payment callbacks and IPN endpoints.
