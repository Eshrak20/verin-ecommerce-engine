# cPanel Shared Hosting --- Laravel Queue Cron Job Setup

This guide configures Laravel queue processing on cPanel shared hosting
without Supervisor.

It is intended for the `ilabs-ecommerce` Laravel application and its
SSLCOMMERZ payment-verification jobs.

> **How it works:** cPanel starts a queue worker every minute. The
> worker processes available jobs and exits when the queue is empty.
> This is not a continuously running worker.

------------------------------------------------------------------------

## 1. Requirements

Confirm that your hosting plan provides:

-   cPanel Cron Jobs.
-   PHP CLI (command-line PHP) compatible with the Laravel application's
    PHP requirements.
-   A database connection available to Artisan commands.
-   Permission to execute `php artisan` from Cron Jobs.
-   Ideally, the Linux `flock` command to prevent overlapping workers.

If PHP CLI or Cron Jobs are disabled, contact your hosting provider.

## 2. Confirm the Laravel queue configuration

In the production `.env` file, configure the queue connection. For a
database-backed queue:

``` env
QUEUE_CONNECTION=database
```

Check `config/queue.php`. The database queue's `retry_after` should be
greater than the worker timeout. For example:

``` php
'retry_after' => 90,
```

This guide uses a worker timeout of 30 seconds.

Make sure the queue tables exist. If they do not, create and run the
relevant migrations during deployment:

``` bash
php artisan make:queue-table
php artisan migrate --force
```

Do not run the queue-table generator if the migration/table already
exists. If your project already has the `jobs` and `failed_jobs` tables,
no new migration is needed.

## 3. Find your actual hosting paths

Do not copy the example paths without checking them.

### Find the Laravel project directory

In cPanel, open **File Manager**, locate the Laravel project, and
identify the directory containing `artisan`.

Example:

``` text
/home/CPANEL_USERNAME/public_html/ecommerce-engine
```

For security, it is preferable to keep the Laravel application outside
`public_html` and expose only its `public` directory, if your hosting
setup supports that structure.

### Find the PHP CLI executable

If SSH access is available, run:

``` bash
which php
php -v
```

On cPanel/CloudLinux servers, a PHP 8.5 CLI path may look like:

``` text
/opt/cpanel/ea-php85/root/usr/bin/php
```

The path depends on your hosting provider and installed PHP version. Use
the path returned by your server, not the example above.

### Check `flock`

``` bash
which flock
```

If available, note its path. It is commonly `/usr/bin/flock`.

## 4. Test the worker manually

Connect through SSH and replace the example paths with your actual
paths:

``` bash
cd /home/CPANEL_USERNAME/public_html/ecommerce-engine

/opt/cpanel/ea-php85/root/usr/bin/php artisan queue:work database \
  --queue=payments,default \
  --sleep=3 \
  --tries=4 \
  --timeout=30 \
  --stop-when-empty
```

Expected behavior:

1.  Laravel connects to the configured database queue.
2.  It processes available jobs, checking the `payments` queue before
    `default`.
3.  It exits after the queue becomes empty.

If your queue connection is not named `database`, replace the first
argument after `queue:work` with the connection name configured in
`config/queue.php`. If your application uses Redis, for example, use the
appropriate Redis connection and ensure the host supports it.

If this command fails, fix the error before configuring Cron Jobs.

## 5. Create a log directory

Prefer storing worker logs outside `public_html`.

For example, if SSH is available:

``` bash
mkdir -p /home/CPANEL_USERNAME/logs
```

Make sure the cPanel account can write to this directory.

## 6. Configure the cPanel Cron Job

In cPanel, open:

**Advanced → Cron Jobs**

Under **Add New Cron Job**, select **Once Per Minute** or use this
schedule:

  Field     Value
  --------- -------
  Minute    `*`
  Hour      `*`
  Day       `*`
  Month     `*`
  Weekday   `*`

### Recommended command (with `flock`)

Use this command after replacing all example paths:

``` bash
/usr/bin/flock -n /home/CPANEL_USERNAME/.ilabs-ecommerce-queue.lock /bin/sh -c 'cd /home/CPANEL_USERNAME/public_html/ecommerce-engine && /opt/cpanel/ea-php85/root/usr/bin/php artisan queue:work database --queue=payments,default --sleep=3 --tries=4 --timeout=30 --stop-when-empty' >> /home/CPANEL_USERNAME/logs/ilabs-ecommerce-queue.log 2>&1
```

This command:

-   Uses `flock -n` to skip a run if another worker is already active.
-   Changes to the Laravel project directory.
-   Runs the queue worker using the specified PHP CLI executable.
-   Processes payment jobs before default jobs.
-   Exits when no jobs remain.
-   Appends standard output and errors to a log outside `public_html`.

Check the paths for `flock` and `/bin/sh` on your hosting account. If
`which flock` returns a different path, use that path.

### Alternative command (if `flock` is unavailable)

Only use this if your hosting provider confirms that Cron Jobs will not
overlap, or provides another overlap-prevention mechanism:

``` bash
cd /home/CPANEL_USERNAME/public_html/ecommerce-engine && /opt/cpanel/ea-php85/root/usr/bin/php artisan queue:work database --queue=payments,default --sleep=3 --tries=4 --timeout=30 --stop-when-empty >> /home/CPANEL_USERNAME/logs/ilabs-ecommerce-queue.log 2>&1
```

Save the Cron Job.

## 7. Verify that it works

1.  Confirm the Cron Job appears in cPanel.
2.  Dispatch a test job in a safe environment, or trigger a legitimate
    test payment flow using the payment gateway's sandbox.
3.  Check the Laravel queue tables:
    -   `jobs`: jobs waiting to be processed.
    -   `failed_jobs`: jobs that exhausted their attempts.
4.  Inspect the worker log:

``` bash
tail -f /home/CPANEL_USERNAME/logs/ilabs-ecommerce-queue.log
```

Some cPanel plans do not provide SSH or direct log access. In that case,
use cPanel's Cron Job email/output options or ask the hosting provider
how to inspect Cron execution errors.

## 8. Troubleshooting

### Jobs remain in `jobs`

Check:

-   The Cron Job is enabled and scheduled every minute.
-   The command uses the correct project directory.
-   The PHP CLI version is compatible with the application.
-   `QUEUE_CONNECTION` points to the intended queue backend.
-   The database credentials and queue tables are correct.
-   The cPanel account can execute Artisan and write to `storage` and
    `bootstrap/cache`.

### Jobs appear in `failed_jobs`

Inspect failed jobs:

``` bash
php artisan queue:failed
```

After fixing the underlying issue, retry them:

``` bash
php artisan queue:retry all
```

Use `queue:flush` only if you intentionally want to permanently delete
failed-job records.

### Cron Job reports a PHP or Artisan error

Run the exact command manually over SSH. Check the PHP CLI path, project
path, PHP extensions, environment configuration, and file permissions.

### A worker is skipped by `flock`

Another worker is holding the lock. Check whether a previous worker is
still running and whether the hosting provider is terminating
long-running processes as expected.

## 9. Shared-hosting limitations

-   A one-minute Cron schedule does not mean jobs execute instantly; a
    newly queued job may wait nearly a minute before the next run.
-   The hosting provider may impose process, CPU, memory, or
    execution-time limits.
-   A job that exceeds the host's allowed execution time may be
    terminated.
-   `flock` prevents overlapping executions only when it is available
    and all scheduled runs use the same lock file.
-   The `--stop-when-empty` option makes the worker exit after
    processing the current queue. It is appropriate for periodic Cron
    execution, unlike a permanently running `queue:work` process.

For high-volume stores, time-sensitive payment processing, or workloads
that exceed shared-hosting limits, use a VPS or managed hosting service
with a persistent queue worker (for example, Supervisor).

## 10. SSLCOMMERZ notes

-   The success, fail, and cancel browser callbacks are not proof that a
    payment succeeded.
-   The application must verify the transaction directly with SSLCOMMERZ
    before marking it paid.
-   The IPN endpoint must be publicly reachable over HTTPS.
-   The callback/IPN should dispatch the verification job to the
    `payments` queue.
-   The Cron Job must process the same queue backend and database used
    by the web application.
-   Keep payment credentials in protected environment/configuration
    storage; never put credentials in the Cron command.

------------------------------------------------------------------------

## Deployment checklist

-   [ ] Production `.env` has the correct `QUEUE_CONNECTION`.
-   [ ] Queue tables exist and migrations are applied.
-   [ ] `retry_after` is greater than the worker timeout.
-   [ ] Correct Laravel project directory identified.
-   [ ] Correct PHP CLI executable identified and tested.
-   [ ] Manual `queue:work ... --stop-when-empty` test succeeds.
-   [ ] Log directory exists outside `public_html` and is writable.
-   [ ] cPanel Cron Job is scheduled every minute.
-   [ ] `flock` overlap protection is configured, if available.
-   [ ] A sandbox payment test confirms that a queued verification job
    is processed.
-   [ ] Failed jobs and Cron logs are checked after testing.
