<?php

namespace Tests\Feature;

use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\Stage;
use Database\Seeders\BabyFoodSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecipeSearchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(BabyFoodSeeder::class);
    }

    public function test_食材名で検索できる(): void
    {
        $this->get('/recipes?ingredient=' . urlencode('鮭'))
            ->assertOk()
            ->assertSee('鮭とじゃがいものミルク煮')
            ->assertDontSee('納豆とにんじんのおかゆ');
    }

    public function test_ヒットしない食材は0件表示になる(): void
    {
        $this->get('/recipes?ingredient=' . urlencode('存在しない食材'))
            ->assertOk()
            ->assertSee('見つかりませんでした');
    }

    public function test_献立提案が主食とおかずを返す(): void
    {
        $this->getJson('/menu?stage=7-8')
            ->assertOk()
            ->assertJsonStructure(['stage', 'staple' => ['id', 'title'], 'side' => ['id', 'title']])
            ->assertJsonPath('staple.category', '主食')
            ->assertJsonPath('side.category', 'おかず');
    }

    public function test_存在しない時期はバリデーションエラーになる(): void
    {
        $this->getJson('/menu?stage=99-99')->assertUnprocessable();
    }

    public function test_お気に入りを登録と解除できる(): void
    {
        $recipe = Recipe::firstOrFail();

        $this->postJson("/recipes/{$recipe->id}/favorite")
            ->assertOk()
            ->assertJson(['favorited' => true]);
        $this->assertDatabaseHas('favorites', ['recipe_id' => $recipe->id, 'user_id' => 1]);

        // 二重登録しても1件のまま
        $this->postJson("/recipes/{$recipe->id}/favorite")->assertOk();
        $this->assertDatabaseCount('favorites', 1);

        $this->deleteJson("/recipes/{$recipe->id}/favorite")
            ->assertOk()
            ->assertJson(['favorited' => false]);
        $this->assertDatabaseCount('favorites', 0);
    }

    public function test_モデルリレーションが引ける(): void
    {
        $stage = Stage::where('code', '7-8')->firstOrFail();
        $this->assertGreaterThan(0, $stage->recipes()->count());

        $salmon = Ingredient::where('name', '鮭')->firstOrFail();
        $this->assertSame('鮭とじゃがいものミルク煮', $salmon->recipes->first()->title);
    }
}
