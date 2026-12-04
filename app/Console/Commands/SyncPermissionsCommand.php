<?php

namespace App\Console\Commands;

use App\Services\Rbac\PermissionSyncService;
use Illuminate\Console\Command;
use Throwable;

class SyncPermissionsCommand extends Command
{
    protected $signature = 'permissions:sync {--apply : Persist missing permissions. Without this option the command only previews.}';

    protected $description = 'Discover configured admin permissions and optionally create missing permission records.';

    public function handle(PermissionSyncService $syncService): int
    {
        try {
            $result = $syncService->sync(apply: (bool) $this->option('apply'));
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info($result['apply'] ? 'Applying RBAC permission sync.' : 'Previewing RBAC permission sync. Use --apply to write changes.');
        $this->line('Guard: '.$result['guard']);
        $this->line('Discovered permissions: '.count($result['permissions']));
        $this->line('Existing permissions: '.count($result['existing']));
        $this->line('Missing permissions: '.count($result['missing']));
        $this->line('Created permissions: '.count($result['created']));

        if ($result['missing'] !== []) {
            $this->warn('Missing: '.implode(', ', $result['missing']));
        }

        if ($result['created'] !== []) {
            $this->info('Created: '.implode(', ', $result['created']));
        }

        if ($result['unmapped'] !== []) {
            $this->error('Unmapped managed routes: '.implode(', ', $result['unmapped']));
            $this->line('Add explicit mappings in config/rbac.php route_permissions, or rename routes to {prefix}{resource}.{index|show|store|update|destroy}.');

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
