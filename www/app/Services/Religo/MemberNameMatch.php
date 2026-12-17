<?php

namespace App\Services\Religo;

/**
 * 氏名照合用の正規化（Zoom 取込・紹介者突合で共用）。
 */
final class MemberNameMatch
{
    public static function normalize(string $name): string
    {
        $name = trim($name);
        if ($name === '') {
            return '';
        }
        $name = preg_replace('/[\s　]+/u', '', $name) ?? $name;

        return $name;
    }

    public static function namesEquivalent(?string $a, ?string $b): bool
    {
        if ($a === null || $b === null) {
            return false;
        }
        $na = self::normalize($a);
        $nb = self::normalize($b);

        return $na !== '' && $na === $nb;
    }
}