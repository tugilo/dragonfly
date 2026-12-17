<?php

namespace App\Services\Religo;

use App\Models\Member;
use App\Models\OneToOne;

/**
 * COMMON §0.9: 121 subject 種別と紹介者の解決。
 */
final class ReferralOneToOneSubjectContext
{
    public const KIND_HOME_CHAPTER = 'home_chapter';

    public const KIND_OTHER_CHAPTER = 'other_chapter';

    public const KIND_GUEST_OR_VISITOR = 'guest_or_visitor';

    /**
     * @param  list<array{id: int, name: string, category: string|null}>  $roster
     */
    public static function resolve(OneToOne $oneToOne, array $roster): array
    {
        $oneToOne->loadMissing('targetMember:id,name,type,workspace_id');

        $target = $oneToOne->targetMember;
        $workspaceId = $oneToOne->workspace_id !== null ? (int) $oneToOne->workspace_id : null;

        $kind = self::subjectKind($target, $workspaceId);
        $referrerMemberId = self::resolveReferrerMemberId(
            (string) $oneToOne->notes,
            $roster,
        );

        return [
            'subject_kind' => $kind,
            'referrer_member_id' => $referrerMemberId,
            'allow_home_member_targets' => $kind === self::KIND_OTHER_CHAPTER
                || $kind === self::KIND_GUEST_OR_VISITOR,
        ];
    }

    public static function subjectKind(?Member $target, ?int $workspaceId): string
    {
        if ($target === null) {
            return self::KIND_GUEST_OR_VISITOR;
        }

        $type = strtolower((string) ($target->type ?? ''));
        if (in_array($type, ['guest', 'visitor', 'ビジター', 'ゲスト'], true)) {
            return self::KIND_GUEST_OR_VISITOR;
        }

        if ($workspaceId === null) {
            return self::KIND_GUEST_OR_VISITOR;
        }

        if ($target->workspace_id === null) {
            return self::KIND_GUEST_OR_VISITOR;
        }

        if ((int) $target->workspace_id !== $workspaceId) {
            return self::KIND_OTHER_CHAPTER;
        }

        return self::KIND_HOME_CHAPTER;
    }

    /**
     * @param  list<array{id: int, name: string, category: string|null}>  $roster
     */
    public static function resolveReferrerMemberId(string $notes, array $roster): ?int
    {
        $candidates = self::extractReferrerNameCandidates($notes);
        if ($candidates === []) {
            return null;
        }

        foreach ($candidates as $label) {
            $id = self::matchRosterByName($label, $roster);
            if ($id !== null) {
                return $id;
            }
        }

        return null;
    }

    /**
     * @return list<string>
     */
    private static function extractReferrerNameCandidates(string $notes): array
    {
        $out = [];
        if (preg_match('/referrer_name_ja:\s*["\']?([^"\'\n]+)["\']?/u', $notes, $m)) {
            $out[] = trim($m[1]);
        }
        if (preg_match('/紹介者[：:\s]+([^\n]+)/u', $notes, $m)) {
            $out[] = trim($m[1]);
        }
        if (preg_match('/(\S{2,12})[さん]?(?:紹介|につな|紹介の)/u', $notes, $m)) {
            $out[] = trim($m[1]);
        }

        return array_values(array_unique(array_filter($out, static fn (string $s) => $s !== '')));
    }

    /**
     * @param  list<array{id: int, name: string, category: string|null}>  $roster
     */
    private static function matchRosterByName(string $label, array $roster): ?int
    {
        $normalized = MemberNameMatch::normalize($label);
        if ($normalized === '') {
            return null;
        }

        foreach ($roster as $row) {
            $name = (string) ($row['name'] ?? '');
            if ($name === '') {
                continue;
            }
            if (MemberNameMatch::namesEquivalent($name, $label)) {
                return (int) $row['id'];
            }
            $rosterNorm = MemberNameMatch::normalize($name);
            if (str_contains($rosterNorm, $normalized) || str_contains($normalized, $rosterNorm)) {
                return (int) $row['id'];
            }
        }

        return null;
    }
}