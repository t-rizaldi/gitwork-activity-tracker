<?php

namespace App\Console\Commands;

use App\Models\Repository;
use App\Models\User;
use App\Services\GitHubSyncService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SyncGithubCommitsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'github:sync-commits {--user= : User ID to sync for}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync GitHub commits for active repositories';

    /**
     * Execute the console command.
     */
    public function handle(GitHubSyncService $syncService): int
    {
        $userId = $this->option('user');

        $usersQuery = User::whereNotNull('github_token')
            ->whereNotNull('github_username');

        if ($userId) {
            $usersQuery->where('id', $userId);
        }

        $users = $usersQuery->get();

        if ($users->isEmpty()) {
            $this->warn('No users found with GitHub credentials.');

            return Command::SUCCESS;
        }

        $activeRepositories = Repository::where('is_active', true)->get();

        if ($activeRepositories->isEmpty()) {
            $this->warn('No active repositories found to sync.');

            return Command::SUCCESS;
        }

        $this->info("Starting GitHub sync for {$users->count()} users and {$activeRepositories->count()} repositories.");

        foreach ($users as $user) {
            $this->info("Syncing for user: {$user->name} ({$user->github_username})");

            foreach ($activeRepositories as $repository) {
                $this->line("  -> Syncing repo: {$repository->owner}/{$repository->name}");

                try {
                    $syncService->syncCommits($user, $repository);
                } catch (\Exception $e) {
                    $this->error('     Failed: '.$e->getMessage());
                    Log::error("Command github:sync-commits failed for repo {$repository->name}: ".$e->getMessage());
                }
            }
        }

        $this->info('Sync completed successfully.');

        return Command::SUCCESS;
    }
}
