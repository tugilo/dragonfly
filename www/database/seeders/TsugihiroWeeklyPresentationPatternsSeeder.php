<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

/**
 * 次廣（members.id=37）のウィークリー稿 A〜E。Living Document §2.5.7 / §2.5.8。
 */
class TsugihiroWeeklyPresentationPatternsSeeder extends Seeder
{
    public const MEMBER_ID = 37;

    public function run(): void
    {
        $member = Member::query()->find(self::MEMBER_ID);
        if ($member === null) {
            return;
        }

        $patterns = self::patterns();
        $byId = array_column($patterns, 'body', 'id');
        $activeId = array_key_exists((string) $member->weekly_presentation_active_id, $byId)
            ? (string) $member->weekly_presentation_active_id
            : 'A';

        $member->weekly_presentation_patterns = $patterns;
        $member->weekly_presentation_active_id = $activeId;
        $member->weekly_presentation_body = $byId[$activeId];
        $member->save();
    }

    /**
     * @return list<array{id: string, label: string, body: string}>
     */
    public static function patterns(): array
    {
        return [
            [
                'id' => 'A',
                'label' => '定番',
                'body' => <<<'TEXT'
AI業務改善システム構築の次廣です。

探す・書き写す・確認する。
社内でこの作業に、毎日何時間も使っていませんか。
私はそれを減らして、本来の仕事に使う時間を取り戻す仕事をしています。

紹介してほしいのは、
忙しいのに社内の作業に追われている会社と、
その会社を顧問先に持つ士業の方です。

AI業務改善システム構築の次廣でした。
TEXT,
            ],
            [
                'id' => 'B',
                'label' => '26年',
                'body' => <<<'TEXT'
AI業務改善システム構築の次廣です。

システムエンジニアとして26年。
パソコンの中のファイルを探して、書き写して、確認する。
この毎日の作業を減らして、本来の仕事に使う時間を取り戻しています。

紹介してほしいのは、
社内作業に追われている会社と、
その会社を顧問先に持つ士業の方です。

AI業務改善システム構築の次廣でした。
TEXT,
            ],
            [
                'id' => 'C',
                'label' => '属人化',
                'body' => <<<'TEXT'
AI業務改善システム構築の次廣です。

「この仕事、あの人しか分からない」。
そんな業務を誰が見ても追える形にして、
担当者が休んでも止まらない会社にする仕事をしています。

紹介してほしいのは、
特定の人に業務が集中している会社と、
その会社を顧問先に持つ士業の方です。

AI業務改善システム構築の次廣でした。
TEXT,
            ],
            [
                'id' => 'D',
                'label' => '士業',
                'body' => <<<'TEXT'
AI業務改善システム構築の次廣です。

顧問先の社長から「事務作業が回らない」と相談されたことはありませんか。
私は、探す・書き写す・確認するを減らして、
顧問先の時間を取り戻す仕事をしています。

紹介してほしいのは、
忙しい会社を顧問先に持つ、
税理士・社労士・コンサルの方です。

AI業務改善システム構築の次廣でした。
TEXT,
            ],
            [
                'id' => 'E',
                'label' => '多店舗',
                'body' => <<<'TEXT'
AI業務改善システム構築の次廣です。

店舗ごとにバラバラな注文と顧客情報を一つにまとめ、
本部も現場も同じ情報を見られるようにして、
人を増やさずに回る土台を作っています。

紹介してほしいのは、
店舗や現場が増えて、社内作業が追いつかない会社と、
その会社を顧問先に持つ士業の方です。

AI業務改善システム構築の次廣でした。
TEXT,
            ],
        ];
    }
}
