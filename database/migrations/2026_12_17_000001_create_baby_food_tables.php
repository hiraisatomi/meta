<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stages', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // 5-6 / 7-8 / 9-11 / 12-18
            $table->string('name'); // ゴックン期 など
            $table->unsignedTinyInteger('meals_per_day');
            $table->string('texture'); // 固さの目安
            $table->text('guideline')->nullable(); // 1回当たりの目安量
            $table->text('daily_flow')->nullable(); // 1日の流れ（離乳食時刻＋ミルク量）
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stage_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('category'); // 主食 / おかず / デザート
            $table->boolean('is_handheld')->default(false);
            $table->boolean('is_freezable')->default(false);
            $table->text('point')->nullable();
            $table->text('caution')->nullable();
            $table->timestamps();
        });

        Schema::create('ingredients', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('recipe_ingredients', function (Blueprint $table) {
            $table->foreignId('recipe_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ingredient_id')->constrained()->cascadeOnDelete();
            $table->string('amount')->nullable(); // 分量テキスト
            $table->unsignedInteger('sort_order')->default(0);
            $table->primary(['recipe_id', 'ingredient_id']);
        });

        Schema::create('recipe_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recipe_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->text('body');
            $table->timestamps();
        });

        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recipe_id')->constrained()->cascadeOnDelete();
            // 認証なし運用から始めるため外部キー制約は付けない。
            // 認証導入時に foreignId('user_id')->constrained() へ変更する。
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->timestamps();
            $table->unique(['recipe_id', 'user_id']); // 二重登録防止
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorites');
        Schema::dropIfExists('recipe_steps');
        Schema::dropIfExists('recipe_ingredients');
        Schema::dropIfExists('ingredients');
        Schema::dropIfExists('recipes');
        Schema::dropIfExists('stages');
    }
};
