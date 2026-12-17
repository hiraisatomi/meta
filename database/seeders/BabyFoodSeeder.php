<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\Stage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BabyFoodSeeder extends Seeder
{
    /**
     * 4時期＋サンプルレシピを投入する。
     * 何度実行しても同じ状態になるよう updateOrCreate で冪等にしている。
     * 実行: php artisan db:seed --class=BabyFoodSeeder
     * （DatabaseSeeder から $this->call(BabyFoodSeeder::class) してもよい）
     */
    public function run(): void
    {
        $stages = collect([
            ['code' => '5-6', 'name' => 'ゴックン期（5〜6か月）', 'meals_per_day' => 1,
                'texture' => 'なめらかにすりつぶした状態',
                'guideline' => 'つぶしがゆから1さじずつ。野菜はすりつぶして少量から。',
                'daily_flow' => '10:00 離乳食＋ミルク／それ以外はミルク欲しがるだけ'],
            ['code' => '7-8', 'name' => 'モグモグ期（7〜8か月）', 'meals_per_day' => 2,
                'texture' => '舌でつぶせる固さ（豆腐くらい）',
                'guideline' => '全がゆ50〜80g、野菜・果物20〜30g、魚・肉10〜15g（豆腐30〜40g）',
                'daily_flow' => '10:00 離乳食＋ミルク／14:00 ミルク／18:00 離乳食＋ミルク／21:00 ミルク'],
            ['code' => '9-11', 'name' => 'カミカミ期（9〜11か月）', 'meals_per_day' => 3,
                'texture' => '歯ぐきでつぶせる固さ（バナナくらい）',
                'guideline' => '全がゆ90g〜軟飯80g、野菜・果物30〜40g、魚・肉15g',
                'daily_flow' => '8:00・12:00・18:00 離乳食、食後にミルク。手づかみ食べを促す'],
            ['code' => '12-18', 'name' => 'パクパク期（12〜18か月）', 'meals_per_day' => 3,
                'texture' => '歯ぐきでかめる固さ（肉だんごくらい）',
                'guideline' => '軟飯90g〜ご飯80g、野菜・果物40〜50g、魚・肉15〜20g、牛乳1日250ml目安',
                'daily_flow' => '8:00・12:00・18:00 食事＋おやつ1〜2回'],
        ])->mapWithKeys(function (array $data, int $i) {
            $stage = Stage::updateOrCreate(
                ['code' => $data['code']],
                $data + ['sort_order' => $i],
            );

            return [$data['code'] => $stage];
        });

        // [時期コード, タイトル, 区分, 手づかみ, 冷凍OK, ポイント, 材料[名前=>分量], 手順[]]
        $recipes = [
            ['5-6', 'にんじんがゆ', '主食', false, true,
                'にんじんの甘みで食べやすい。',
                ['米' => '大さじ1（10倍がゆ）', 'にんじん' => '10g'],
                ['10倍がゆを作り、すりつぶす', 'にんじんをやわらかくゆでて裏ごしし、混ぜる']],
            ['7-8', 'しらすと小松菜のおかゆ', '主食', false, true,
                'しらすは塩抜きしてから。',
                ['米' => '5倍がゆ50〜80g', 'しらす' => '10g', '小松菜' => '10g'],
                ['しらすに熱湯をかけて塩抜きし、細かく刻む', '小松菜をゆでて細かく刻む', '5倍がゆに混ぜてひと煮立ちさせる']],
            ['7-8', 'かぼちゃ入りうどん', '主食', false, false,
                'うどんは短く切って舌でつぶせる固さに。',
                ['うどん' => 'ゆで40g', 'かぼちゃ' => '15g', 'だし' => '適量'],
                ['かぼちゃをやわらかくゆでて粗つぶしにする', 'うどんをやわらかくゆでて1cmに切る', 'だしで煮てかぼちゃを混ぜる']],
            ['7-8', '納豆とにんじんのおかゆ', '主食', false, false,
                '納豆はひきわりを使うと刻む手間が省ける。',
                ['米' => '5倍がゆ50〜80g', '納豆' => '10g', 'にんじん' => '10g'],
                ['にんじんをやわらかくゆでてみじん切りにする', '納豆を細かく刻む', 'おかゆに混ぜて温める']],
            ['7-8', '鶏ささみと野菜のとろみ煮', 'おかず', false, true,
                'とろみをつけると飲み込みやすい。',
                ['鶏ささみ' => '10〜15g', 'にんじん' => '10g', 'ブロッコリー' => '10g', '片栗粉' => '少々'],
                ['ささみをゆでて細かくほぐす', '野菜をやわらかくゆでてみじん切りにする', 'だしで煮て水溶き片栗粉でとろみをつける']],
            ['7-8', '鮭とじゃがいものミルク煮', 'おかず', false, true,
                '鮭は骨と皮を丁寧に除く。',
                ['鮭' => '10〜15g', 'じゃがいも' => '20g', '牛乳' => '大さじ2'],
                ['鮭をゆでてほぐし、骨を除く', 'じゃがいもをやわらかくゆでて粗つぶしにする', '牛乳で煮て合わせる']],
            ['7-8', '豆腐とほうれん草の白和え風', 'おかず', false, false,
                '豆腐は加熱してから使う。',
                ['豆腐' => '30〜40g', 'ほうれん草' => '10g', 'にんじん' => '5g'],
                ['豆腐をゆでて水切りし、粗つぶしにする', '野菜をゆでてみじん切りにする', '和えて温める']],
            ['9-11', '軟飯のおにぎり', '主食', true, false,
                '手づかみしやすい棒状に握る。',
                ['米' => '軟飯80g', 'のり' => '少々'],
                ['軟飯をラップで棒状に握る', 'のりを細く巻いて持ちやすくする']],
            ['9-11', '鶏ひき肉と野菜の煮物', 'おかず', false, true,
                '歯ぐきでつぶせる固さに煮る。',
                ['鶏ひき肉' => '15g', 'にんじん' => '15g', '玉ねぎ' => '15g'],
                ['野菜を小さめに切ってやわらかく煮る', 'ひき肉を加えて火を通す']],
            ['12-18', '野菜と卵の炒飯風', '主食', false, false,
                '薄味で、大人の取り分けもできる。',
                ['米' => 'ご飯80g', '卵' => '1/2個', 'にんじん' => '15g', '玉ねぎ' => '15g'],
                ['野菜をみじん切りにして炒める', '卵とご飯を加えて炒め合わせる']],
        ];

        foreach ($recipes as [$code, $title, $category, $handheld, $freezable, $point, $ingredients, $steps]) {
            $recipe = Recipe::updateOrCreate(
                ['stage_id' => $stages[$code]->id, 'title' => $title],
                [
                    'category' => $category,
                    'is_handheld' => $handheld,
                    'is_freezable' => $freezable,
                    'point' => $point,
                    'caution' => '初めての食材は午前中に少量から試してください。',
                ],
            );

            $sync = [];
            foreach (array_values($ingredients) as $i => $amount) {
                $name = array_keys($ingredients)[$i];
                $ingredient = Ingredient::firstOrCreate(['name' => $name]);
                $sync[$ingredient->id] = ['amount' => $amount, 'sort_order' => $i];
            }
            $recipe->ingredients()->sync($sync);

            DB::table('recipe_steps')->where('recipe_id', $recipe->id)->delete();
            foreach ($steps as $i => $body) {
                DB::table('recipe_steps')->insert([
                    'recipe_id' => $recipe->id,
                    'sort_order' => $i,
                    'body' => $body,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
