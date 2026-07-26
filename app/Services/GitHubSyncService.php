<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\GithubCommit;
use App\Models\Repository;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GitHubSyncService
{
    private const GITHUB_API_URL = 'https://api.github.com';

    /**
     * Sinkronisasi commit dari GitHub ke database.
     */
    public function syncCommits(User $user, Repository $repository): void
    {
        if (empty($user->github_token) || empty($user->github_username)) {
            Log::warning("Cannot sync for user {$user->name}: Missing GitHub Token or Username.");

            return;
        }

        $since = $repository->last_synced_at
            ? $repository->last_synced_at->toIso8601String()
            : Carbon::now()->subDays(30)->toIso8601String(); // Default 30 hari ke belakang

        $response = Http::withHeaders([
            'Accept' => 'application/vnd.github.v3+json',
            'Authorization' => "Bearer {$user->github_token}",
            'X-GitHub-Api-Version' => '2022-11-28',
        ])->get(self::GITHUB_API_URL."/repos/{$repository->owner}/{$repository->name}/commits", [
            'author' => $user->github_username,
            'since' => $since,
            'per_page' => 100,
        ]);

        if ($response->failed()) {
            Log::error("Failed to fetch commits for repo {$repository->owner}/{$repository->name}: ".$response->body());

            return;
        }

        $commits = $response->json();

        if (empty($commits)) {
            $repository->update(['last_synced_at' => now()]);

            return;
        }

        foreach ($commits as $commitData) {
            $this->processCommit($user, $repository, $commitData);
        }

        // Update last synced at
        $repository->update(['last_synced_at' => now()]);
    }

    /**
     * Proses individual commit dan simpan ke database.
     */
    private function processCommit(User $user, Repository $repository, array $commitData): void
    {
        $commitHash = $commitData['sha'];

        // Cek jika commit sudah ada
        $exists = GithubCommit::where('commit_hash', $commitHash)->exists();
        if ($exists) {
            return;
        }

        $commitMessage = $commitData['commit']['message'] ?? '';
        $commitDate = Carbon::parse($commitData['commit']['author']['date']);
        $commitUrl = $commitData['html_url'] ?? '';

        // Ambil baris pertama dari commit message sebagai judul (biasanya subject)
        $title = strtok($commitMessage, "\n");
        if (strlen($title) > 255) {
            $title = substr($title, 0, 252).'...';
        }

        // Create Activity
        $activity = Activity::create([
            'user_id' => $user->id,
            'repository_id' => $repository->id,
            'title' => $title,
            'description' => $commitMessage,
            'activity_date' => $commitDate->toDateString(),
            'status' => 'Selesai',
            'source' => 'github',
        ]);

        // Create GithubCommit Record
        GithubCommit::create([
            'activity_id' => $activity->id,
            'commit_hash' => $commitHash,
            'commit_url' => $commitUrl,
            'original_message' => $commitMessage,
            'committed_at' => $commitDate,
        ]);
    }

    /**
     * Verifikasi token GitHub PAT dan username
     */
    public function verifyToken(string $token): array|false
    {
        $response = Http::withHeaders([
            'Accept' => 'application/vnd.github.v3+json',
            'Authorization' => "Bearer {$token}",
            'X-GitHub-Api-Version' => '2022-11-28',
        ])->get(self::GITHUB_API_URL.'/user');

        if ($response->successful()) {
            return $response->json();
        }

        return false;
    }
}
