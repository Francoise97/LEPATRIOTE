<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class SportsScoreService
{
    private const API_URL = 'https://v3.football.api-sports.io/fixtures';
    private const CACHE_TTL = 900;

    private const LIVE_STATUSES = ['1H', '2H', 'HT', 'ET', 'BT', 'P', 'INT', 'LIVE'];
    private const FINISHED_STATUSES = ['FT', 'AET', 'PEN'];

    public function enabled(): bool
    {
        return ! empty(Setting::get('sports_api_key'));
    }

    public function today(): array
    {
        if (! $this->enabled()) {
            return ['groups' => [], 'liveCount' => 0, 'updatedAt' => null];
        }

        $data = Cache::remember('sports_scores_today', self::CACHE_TTL, function () {
            return $this->fetch('date', now()->toDateString());
        });

        return [
            'groups' => $data['groups'] ?? [],
            'liveCount' => $data['liveCount'] ?? 0,
            'updatedAt' => $data['fetchedAt'] ?? null,
            'error' => $data['error'] ?? false,
        ];
    }

    public function liveSummary(int $limit = 10): array
    {
        $today = $this->today();

        $live = [];
        foreach ($today['groups'] as $group) {
            foreach ($group['matches'] as $match) {
                if ($match['status'] === 'live') {
                    $live[] = $match + ['league' => $group['league'], 'country' => $group['country']];
                }
            }
        }

        return array_slice($live, 0, $limit);
    }

    private function fetch(string $type, string $value): array
    {
        $key = Setting::get('sports_api_key');

        try {
            $response = Http::withHeaders(['x-apisports-key' => $key])
                ->timeout(8)
                ->get(self::API_URL, [$type => $value]);

            if (! $response->successful()) {
                return $this->failure();
            }

            $fixtures = $response->json('response', []);
            if (! is_array($fixtures)) {
                return $this->failure();
            }

            return [
                'groups' => $this->normalize($fixtures),
                'liveCount' => $this->countLive($fixtures),
                'fetchedAt' => now()->toIso8601String(),
            ];
        } catch (\Throwable) {
            return $this->failure();
        }
    }

    private function failure(): array
    {
        return ['groups' => [], 'liveCount' => 0, 'error' => true, 'fetchedAt' => null];
    }

    private function normalize(array $fixtures): array
    {
        $groups = [];

        foreach ($fixtures as $fixture) {
            $league = $fixture['league'] ?? [];
            $teams = $fixture['teams'] ?? [];
            $goals = $fixture['goals'] ?? [];
            $fx = $fixture['fixture'] ?? [];
            $status = $fx['status'] ?? [];

            $short = $status['short'] ?? 'NS';
            $state = match (true) {
                in_array($short, self::LIVE_STATUSES, true) => 'live',
                in_array($short, self::FINISHED_STATUSES, true) => 'finished',
                default => 'upcoming',
            };

            $leagueKey = ($league['country'] ?? '').'|'.($league['name'] ?? '');
            $groups[$leagueKey] ??= [
                'league' => $league['name'] ?? 'Compétition',
                'country' => $league['country'] ?? '',
                'logo' => $league['logo'] ?? null,
                'matches' => [],
                '_live' => 0,
            ];
            $groups[$leagueKey]['_live'] += $state === 'live' ? 1 : 0;

            $timestamp = $fx['timestamp'] ?? null;
            $groups[$leagueKey]['matches'][] = [
                'home' => $teams['home']['name'] ?? '?',
                'away' => $teams['away']['name'] ?? '?',
                'homeLogo' => $teams['home']['logo'] ?? null,
                'awayLogo' => $teams['away']['logo'] ?? null,
                'homeScore' => $goals['home'] ?? null,
                'awayScore' => $goals['away'] ?? null,
                'status' => $state,
                'statusLabel' => $this->statusLabel($state, $short, $status['elapsed'] ?? null),
                'minute' => $status['elapsed'] ?? null,
                'time' => $timestamp ? \Carbon\Carbon::createFromTimestamp($timestamp)->format('H:i') : null,
                'date' => $timestamp ? \Carbon\Carbon::createFromTimestamp($timestamp)->format('d/m/Y') : null,
            ];
        }

        foreach ($groups as &$group) {
            usort($group['matches'], fn ($a, $b) => [$a['status'] === 'live' ? 0 : ($a['status'] === 'upcoming' ? 1 : 2), $a['time'] ?? ''] <=> [$b['status'] === 'live' ? 0 : ($b['status'] === 'upcoming' ? 1 : 2), $b['time'] ?? '']);
        }
        unset($group);

        uasort($groups, fn ($a, $b) => [$b['_live'], $a['country'], $a['league']] <=> [$a['_live'], $b['country'], $b['league']]);

        return array_values(array_map(function ($group) {
            unset($group['_live']);

            return $group;
        }, $groups));
    }

    private function countLive(array $fixtures): int
    {
        return count(array_filter($fixtures, fn ($f) => in_array($f['fixture']['status']['short'] ?? '', self::LIVE_STATUSES, true)));
    }

    private function statusLabel(string $state, string $short, $elapsed): string
    {
        return match ($state) {
            'live' => ($elapsed !== null ? $elapsed."'" : 'En direct'),
            'finished' => match ($short) {
                'AET' => 'Après prolong.',
                'PEN' => 'Tirs au but',
                default => 'Terminé',
            },
            default => 'À venir',
        };
    }
}
