<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * F-04 食材検索 / F-05 絞り込み の入力チェック。
 *
 * バリデーションはControllerではなくここに集約する。
 * Controllerは $request->validated() で検証済みの値だけを受け取る。
 */
class RecipeSearchRequest extends FormRequest
{
    /** 認可。検索は誰でも使えるため true（管理画面などでは権限チェックを書く）。 */
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'ingredient' => ['nullable', 'string', 'max:50'],
            'tag' => ['nullable', 'in:主食,手づかみ,冷凍OK'],
            'stage' => ['nullable', 'exists:stages,code'],
        ];
    }

    /** エラーメッセージで使う項目の日本語名。 */
    public function attributes(): array
    {
        return [
            'ingredient' => '食材',
            'tag' => 'タグ',
            'stage' => '時期',
        ];
    }

    /** 個別のエラーメッセージ（必要なものだけ上書きする）。 */
    public function messages(): array
    {
        return [
            'tag.in' => ':attributeは「主食」「手づかみ」「冷凍OK」のいずれかを指定してください。',
            'stage.exists' => ':attributeの指定が正しくありません。',
        ];
    }
}
