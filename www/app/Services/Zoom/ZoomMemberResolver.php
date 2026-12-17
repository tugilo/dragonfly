<?php

namespace App\Services\Zoom;

use App\Models\Member;
use App\Services\Religo\MemberNameMatch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Zoom 取込の相手照合（空白正規化・member 優先・曖昧時は未確定）。
 */
final class ZoomMemberResolver
{
    private const SUGGESTION_LIMIT = 10;

    /**
     * @return array{0: ?int, 1: string} [matched_member_id, match_status]
     */
    public function match(?string $name, ?string $email): array
    {
        $candidates = $this->collectCandidates($name, $email);
        if ($candidates->isEmpty()) {
            if ($name !== null && trim($name) !== '') {
                return [null, 'new'];
            }

            return [null, 'unmatched'];
        }

        $resolved = $this->pickSingleMatch($candidates);
        if ($resolved === null) {
            return [null, 'unmatched'];
        }

        return [$resolved, 'matched'];
    }

    /**
     * @return list<array{id: int, name: string, type: string|null, email: string|null}>
     */
    public function suggestByName(?string $name, int $limit = self::SUGGESTION_LIMIT): array
    {
        $normalized = MemberNameMatch::normalize((string) $name);
        if ($normalized === '') {
            return [];
        }

        $members = Member::query()
            ->select(['id', 'name', 'type', 'email', 'workspace_id', 'left_at'])
            ->orderByDesc('id')
            ->limit(500)
            ->get();

        $scored = [];
        foreach ($members as $member) {
            $memberNorm = MemberNameMatch::normalize((string) $member->name);
            if ($memberNorm === '') {
                continue;
            }
            $score = $this->scoreNameMatch($normalized, $memberNorm);
            if ($score <= 0) {
                continue;
            }
            $scored[] = [
                'score' => $score,
                'row' => [
                    'id' => (int) $member->id,
                    'name' => (string) $member->name,
                    'type' => $member->type,
                    'email' => $member->email,
                ],
            ];
        }

        usort($scored, static function (array $a, array $b): int {
            return $b['score'] <=> $a['score'];
        });

        $out = [];
        foreach ($scored as $row) {
            if (count($out) >= $limit) {
                break;
            }
            $out[] = $row['row'];
        }

        return $out;
    }

    /**
     * @return Collection<int, Member>
     */
    private function collectCandidates(?string $name, ?string $email): Collection
    {
        $byEmail = collect();
        if ($email !== null && trim($email) !== '') {
            $byEmail = Member::query()->where('email', trim($email))->get();
            if ($byEmail->isNotEmpty()) {
                return $byEmail;
            }
        }

        $normalized = MemberNameMatch::normalize((string) $name);
        if ($normalized === '') {
            return collect();
        }

        return Member::query()
            ->whereRaw(
                "REPLACE(REPLACE(TRIM(name), ' ', ''), '　', '') = ?",
                [$normalized],
            )
            ->get();
    }

    /**
     * @param  Collection<int, Member>  $candidates
     */
    private function pickSingleMatch(Collection $candidates): ?int
    {
        $activeMembers = $candidates->filter(function (Member $m): bool {
            return $this->isActiveMemberType($m);
        });

        $pool = $activeMembers->isNotEmpty() ? $activeMembers : $candidates->filter(
            fn (Member $m) => strtolower((string) $m->type) === 'member',
        );
        if ($pool->isEmpty()) {
            $pool = $candidates;
        }

        $pool = $pool->sortByDesc('id')->values();
        if ($pool->count() > 1 && $this->ambiguousActiveMembers($pool)) {
            return null;
        }

        $first = $pool->first();

        return $first !== null ? (int) $first->id : null;
    }

    /**
     * @param  Collection<int, Member>  $pool
     */
    private function ambiguousActiveMembers(Collection $pool): bool
    {
        $active = $pool->filter(fn (Member $m) => $this->isActiveMemberType($m));

        return $active->count() > 1;
    }

    private function isActiveMemberType(Member $member): bool
    {
        if (strtolower((string) $member->type) !== 'member') {
            return false;
        }
        if ($member->left_at !== null) {
            return false;
        }

        return true;
    }

    private function scoreNameMatch(string $needle, string $haystack): int
    {
        if ($needle === $haystack) {
            return 100;
        }
        if (str_starts_with($haystack, $needle) || str_starts_with($needle, $haystack)) {
            return 80;
        }
        if (str_contains($haystack, $needle) || str_contains($needle, $haystack)) {
            return 60;
        }
        $maxLen = max(mb_strlen($needle), mb_strlen($haystack));
        if ($maxLen === 0) {
            return 0;
        }
        $distance = levenshtein($needle, $haystack);
        if ($distance <= 2) {
            return 40 - $distance;
        }

        return 0;
    }
}