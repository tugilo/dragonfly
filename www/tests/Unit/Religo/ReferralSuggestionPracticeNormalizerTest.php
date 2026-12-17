<?php

namespace Tests\Unit\Religo;

use App\Services\Religo\ReferralOneToOneSubjectContext;
use App\Services\Religo\ReferralSuggestionPayloadNormalizer;
use Illuminate\Support\Collection;
use PHPUnit\Framework\TestCase;

class ReferralSuggestionPracticeNormalizerTest extends TestCase
{
    public function test_guest_via_connector_with_referrer_as_connector_is_rejected(): void
    {
        $normalizer = new ReferralSuggestionPayloadNormalizer();
        $raw = json_encode([
            'suggestions' => [[
                'direction' => 'via_connector',
                'corpus_source' => 'member_network',
                'summary' => '誤: 紹介者をつなぎ手に',
                'rationale' => 'テスト',
                'connector_member_id' => 10,
                'suggested_to_member_id' => 37,
                'suggested_contact_label' => '社外候補',
                'confidence' => 'medium',
            ]],
        ], JSON_THROW_ON_ERROR);

        $context = [
            'subject_kind' => ReferralOneToOneSubjectContext::KIND_GUEST_OR_VISITOR,
            'referrer_member_id' => 10,
            'allow_home_member_targets' => true,
            'peer_corpus_empty' => false,
        ];

        $parsed = $normalizer->parseOneToOneSuggestions(
            $raw,
            Collection::make([10, 37, 20]),
            37,
            485,
            true,
            $context,
        );

        $this->assertSame([], $parsed);
    }

    public function test_guest_allows_home_chapter_member_as_to_via_referrer_path(): void
    {
        $normalizer = new ReferralSuggestionPayloadNormalizer();
        $raw = json_encode([
            'suggestions' => [[
                'direction' => 'owner_to_target',
                'corpus_source' => 'self',
                'summary' => '倉持さん経由で自章メンバーへ',
                'rationale' => 'テスト',
                'suggested_from_member_id' => 37,
                'suggested_to_member_id' => 20,
                'confidence' => 'high',
            ]],
        ], JSON_THROW_ON_ERROR);

        $context = [
            'subject_kind' => ReferralOneToOneSubjectContext::KIND_GUEST_OR_VISITOR,
            'referrer_member_id' => 10,
            'allow_home_member_targets' => true,
            'peer_corpus_empty' => false,
        ];

        $parsed = $normalizer->parseOneToOneSuggestions(
            $raw,
            Collection::make([10, 37, 20]),
            37,
            485,
            true,
            $context,
        );

        $this->assertCount(1, $parsed);
        $this->assertSame('via_referrer_to_member', $parsed[0]['direction']);
        $this->assertSame(10, $parsed[0]['suggested_from_member_id']);
        $this->assertSame(20, $parsed[0]['suggested_to_member_id']);
    }

    public function test_referrer_cannot_be_suggested_to_member(): void
    {
        $normalizer = new ReferralSuggestionPayloadNormalizer();
        $raw = json_encode([
            'suggestions' => [[
                'direction' => 'owner_to_target',
                'corpus_source' => 'self',
                'summary' => '紹介者を会う相手にしてはいけない',
                'rationale' => 'テスト',
                'suggested_to_member_id' => 10,
                'confidence' => 'medium',
            ]],
        ], JSON_THROW_ON_ERROR);

        $context = [
            'subject_kind' => ReferralOneToOneSubjectContext::KIND_GUEST_OR_VISITOR,
            'referrer_member_id' => 10,
            'allow_home_member_targets' => true,
            'peer_corpus_empty' => false,
        ];

        $parsed = $normalizer->parseOneToOneSuggestions(
            $raw,
            Collection::make([10, 37, 20]),
            37,
            485,
            true,
            $context,
        );

        $this->assertSame([], $parsed);
    }

    public function test_home_chapter_still_rejects_member_to_member_intro(): void
    {
        $normalizer = new ReferralSuggestionPayloadNormalizer();
        $raw = json_encode([
            'suggestions' => [[
                'direction' => 'owner_to_target',
                'corpus_source' => 'self',
                'summary' => '自章同士',
                'rationale' => 'テスト',
                'suggested_to_member_id' => 20,
                'confidence' => 'medium',
            ]],
        ], JSON_THROW_ON_ERROR);

        $context = [
            'subject_kind' => ReferralOneToOneSubjectContext::KIND_HOME_CHAPTER,
            'referrer_member_id' => null,
            'allow_home_member_targets' => false,
            'peer_corpus_empty' => false,
        ];

        $parsed = $normalizer->parseOneToOneSuggestions(
            $raw,
            Collection::make([37, 20, 10]),
            37,
            10,
            true,
            $context,
        );

        $this->assertSame([], $parsed);
    }
}