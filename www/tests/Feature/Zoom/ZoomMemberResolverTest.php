<?php

namespace Tests\Feature\Zoom;

use App\Models\Member;
use App\Services\Zoom\ZoomMemberResolver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ZoomMemberResolverTest extends TestCase
{
    use RefreshDatabase;

    public function test_whitespace_variant_matches_same_person(): void
    {
        Member::query()->create([
            'name' => '大和田　和学',
            'type' => 'member',
        ]);

        $resolver = new ZoomMemberResolver();
        [$id, $status] = $resolver->match('大和田和学', null);

        $this->assertSame('matched', $status);
        $this->assertNotNull($id);
    }

    public function test_prefers_member_row_over_older_guest(): void
    {
        $guestId = (int) DB::table('members')->insertGetId([
            'name' => '小渕茉那虎',
            'type' => 'visitor',
            'created_at' => now()->subYear(),
            'updated_at' => now()->subYear(),
        ]);
        $memberId = (int) DB::table('members')->insertGetId([
            'name' => '小渕茉那虎',
            'type' => 'member',
            'left_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $resolver = new ZoomMemberResolver();
        [$id, $status] = $resolver->match('小渕茉那虎', null);

        $this->assertSame('matched', $status);
        $this->assertSame($memberId, $id);
        $this->assertNotSame($guestId, $id);
    }

    public function test_ambiguous_active_members_stay_unmatched(): void
    {
        DB::table('members')->insert([
            [
                'name' => '山田太郎',
                'type' => 'member',
                'left_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => '山田太郎',
                'type' => 'member',
                'left_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $resolver = new ZoomMemberResolver();
        [$id, $status] = $resolver->match('山田太郎', null);

        $this->assertNull($id);
        $this->assertSame('unmatched', $status);
    }

    public function test_suggest_includes_whitespace_normalized_hit(): void
    {
        Member::query()->create([
            'name' => '大和田　和学',
            'type' => 'member',
        ]);

        $resolver = new ZoomMemberResolver();
        $suggestions = $resolver->suggestByName('大和田和学');

        $this->assertNotEmpty($suggestions);
        $this->assertStringContainsString('大和田', $suggestions[0]['name']);
    }
}