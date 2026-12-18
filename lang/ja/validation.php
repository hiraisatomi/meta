<?php

return [

    /*
    |--------------------------------------------------------------------------
    | バリデーション言語行
    |--------------------------------------------------------------------------
    |
    | 以下の言語行は、バリデーションクラスが使用するデフォルトのエラーメッセージです。
    | サイズ系のルール（max など）には、文字列・数値・ファイル・配列の
    | 4つのバリエーションがあります。
    |
    */

    'accepted' => ':attributeを承認してください。',
    'accepted_if' => ':otherが:valueの場合、:attributeを承認してください。',
    'active_url' => ':attributeは有効なURLではありません。',
    'after' => ':attributeには、:dateより後の日付を指定してください。',
    'after_or_equal' => ':attributeには、:date以降の日付を指定してください。',
    'alpha' => ':attributeは、アルファベットのみで指定してください。',
    'alpha_dash' => ':attributeは、アルファベットとダッシュ（-）と下線（_）のみで指定してください。',
    'alpha_num' => ':attributeは、英数字のみで指定してください。',
    'array' => ':attributeは配列で指定してください。',
    'ascii' => ':attributeは、半角英数字と記号のみで指定してください。',
    'before' => ':attributeには、:dateより前の日付を指定してください。',
    'before_or_equal' => ':attributeには、:date以前の日付を指定してください。',
    'between' => [
        'array' => ':attributeは、:min個から:max個の間で指定してください。',
        'file' => ':attributeは、:minキロバイトから:maxキロバイトの間で指定してください。',
        'numeric' => ':attributeは、:minから:maxの間で指定してください。',
        'string' => ':attributeは、:min文字から:max文字の間で指定してください。',
    ],
    'boolean' => ':attributeは、trueかfalseを指定してください。',
    'can' => ':attributeに不正な値が含まれています。',
    'confirmed' => ':attributeが確認用と一致しません。',
    'contains' => ':attributeに必要な値が含まれていません。',
    'current_password' => 'パスワードが正しくありません。',
    'date' => ':attributeは有効な日付ではありません。',
    'date_equals' => ':attributeには、:dateと同じ日付を指定してください。',
    'date_format' => ':attributeは:format形式で指定してください。',
    'decimal' => ':attributeは、小数点以下:decimal桁で指定してください。',
    'declined' => ':attributeを辞退してください。',
    'declined_if' => ':otherが:valueの場合、:attributeを辞退してください。',
    'different' => ':attributeと:otherには、異なる値を指定してください。',
    'digits' => ':attributeは:digits桁で指定してください。',
    'digits_between' => ':attributeは、:min桁から:max桁の間で指定してください。',
    'dimensions' => ':attributeの画像サイズが正しくありません。',
    'distinct' => ':attributeに重複した値があります。',
    'doesnt_end_with' => ':attributeは:valuesで終わらないように指定してください。',
    'doesnt_start_with' => ':attributeは:valuesで始まらないように指定してください。',
    'email' => ':attributeは有効なメールアドレスで指定してください。',
    'ends_with' => ':attributeは:valuesのいずれかで終わるように指定してください。',
    'enum' => ':attributeの値が正しくありません。',
    'exists' => ':attributeの値が正しくありません。',
    'extensions' => ':attributeは:valuesのいずれかの拡張子で指定してください。',
    'file' => ':attributeはファイルで指定してください。',
    'filled' => ':attributeを入力してください。',
    'gt' => [
        'array' => ':attributeは:count個より多く指定してください。',
        'file' => ':attributeは:countキロバイトより大きく指定してください。',
        'numeric' => ':attributeは:countより大きく指定してください。',
        'string' => ':attributeは:count文字より多く指定してください。',
    ],
    'gte' => [
        'array' => ':attributeは:count個以上で指定してください。',
        'file' => ':attributeは:countキロバイト以上で指定してください。',
        'numeric' => ':attributeは:count以上で指定してください。',
        'string' => ':attributeは:count文字以上で指定してください。',
    ],
    'hex_color' => ':attributeは有効な16進カラーコードで指定してください。',
    'image' => ':attributeは画像で指定してください。',
    'in' => ':attributeの値が正しくありません。',
    'in_array' => ':attributeの値が:otherに含まれていません。',
    'integer' => ':attributeは整数で指定してください。',
    'ip' => ':attributeは有効なIPアドレスで指定してください。',
    'ipv4' => ':attributeは有効なIPv4アドレスで指定してください。',
    'ipv6' => ':attributeは有効なIPv6アドレスで指定してください。',
    'json' => ':attributeは有効なJSON文字列で指定してください。',
    'list' => ':attributeはリストで指定してください。',
    'lowercase' => ':attributeは小文字で指定してください。',
    'lt' => [
        'array' => ':attributeは:count個未満で指定してください。',
        'file' => ':attributeは:countキロバイト未満で指定してください。',
        'numeric' => ':attributeは:count未満で指定してください。',
        'string' => ':attributeは:count文字未満で指定してください。',
    ],
    'lte' => [
        'array' => ':attributeは:count個以下で指定してください。',
        'file' => ':attributeは:countキロバイト以下で指定してください。',
        'numeric' => ':attributeは:count以下で指定してください。',
        'string' => ':attributeは:count文字以下で指定してください。',
    ],
    'mac_address' => ':attributeは有効なMACアドレスで指定してください。',
    'max' => [
        'array' => ':attributeは、:max個以下で指定してください。',
        'file' => ':attributeは、:maxキロバイト以下で指定してください。',
        'numeric' => ':attributeは、:max以下で指定してください。',
        'string' => ':attributeは、:max文字以下で指定してください。',
    ],
    'max_digits' => ':attributeは:max桁以下で指定してください。',
    'mimes' => ':attributeは:values形式のファイルで指定してください。',
    'mimetypes' => ':attributeは:values形式のファイルで指定してください。',
    'min' => [
        'array' => ':attributeは、:min個以上で指定してください。',
        'file' => ':attributeは、:minキロバイト以上で指定してください。',
        'numeric' => ':attributeは、:min以上で指定してください。',
        'string' => ':attributeは、:min文字以上で指定してください。',
    ],
    'min_digits' => ':attributeは:min桁以上で指定してください。',
    'missing' => ':attributeは指定しないでください。',
    'missing_if' => ':otherが:valueの場合、:attributeは指定しないでください。',
    'missing_unless' => ':otherが:valueでない場合、:attributeは指定しないでください。',
    'missing_with' => ':valuesがある場合、:attributeは指定しないでください。',
    'missing_with_all' => ':valuesがある場合、:attributeは指定しないでください。',
    'multiple_of' => ':attributeは:valueの倍数で指定してください。',
    'not_in' => ':attributeの値が正しくありません。',
    'not_regex' => ':attributeの形式が正しくありません。',
    'numeric' => ':attributeは数値で指定してください。',
    'password' => [
        'letters' => ':attributeは英字を1文字以上含めてください。',
        'mixed' => ':attributeは大文字と小文字を1文字以上含めてください。',
        'numbers' => ':attributeは数字を1文字以上含めてください。',
        'symbols' => ':attributeは記号を1文字以上含めてください。',
        'uncompromised' => '指定された:attributeは漏洩したことがあるため、使用できません。別のものを指定してください。',
    ],
    'present' => ':attributeを指定してください。',
    'present_if' => ':otherが:valueの場合、:attributeを指定してください。',
    'present_unless' => ':otherが:valueでない場合、:attributeを指定してください。',
    'present_with' => ':valuesがある場合、:attributeを指定してください。',
    'present_with_all' => ':valuesがある場合、:attributeを指定してください。',
    'prohibited' => ':attributeは指定できません。',
    'prohibited_if' => ':otherが:valueの場合、:attributeは指定できません。',
    'prohibited_unless' => ':otherが:valuesのいずれかでない場合、:attributeは指定できません。',
    'prohibits' => ':attributeがある場合、:otherは指定できません。',
    'regex' => ':attributeの形式が正しくありません。',
    'required' => ':attributeを入力してください。',
    'required_array_keys' => ':attributeに:valuesを含めてください。',
    'required_if' => ':otherが:valueの場合、:attributeを入力してください。',
    'required_if_accepted' => ':otherが承認されている場合、:attributeを入力してください。',
    'required_if_declined' => ':otherが辞退されている場合、:attributeを入力してください。',
    'required_unless' => ':otherが:valuesのいずれかでない場合、:attributeを入力してください。',
    'required_with' => ':valuesがある場合、:attributeを入力してください。',
    'required_with_all' => ':valuesがある場合、:attributeを入力してください。',
    'required_without' => ':valuesがない場合、:attributeを入力してください。',
    'required_without_all' => ':valuesがない場合、:attributeを入力してください。',
    'same' => ':attributeと:otherを一致させてください。',
    'size' => [
        'array' => ':attributeは:size個で指定してください。',
        'file' => ':attributeは:sizeキロバイトで指定してください。',
        'numeric' => ':attributeは:sizeで指定してください。',
        'string' => ':attributeは:size文字で指定してください。',
    ],
    'starts_with' => ':attributeは:valuesのいずれかで始まるように指定してください。',
    'string' => ':attributeは文字列で指定してください。',
    'timezone' => ':attributeは有効なタイムゾーンで指定してください。',
    'unique' => ':attributeは既に使用されています。',
    'uploaded' => ':attributeのアップロードに失敗しました。',
    'uppercase' => ':attributeは大文字で指定してください。',
    'url' => ':attributeは有効なURLで指定してください。',
    'ulid' => ':attributeは有効なULIDで指定してください。',
    'uuid' => ':attributeは有効なUUIDで指定してください。',

    /*
    |--------------------------------------------------------------------------
    | カスタムバリデーション言語行
    |--------------------------------------------------------------------------
    |
    | ここでは、属性とルールの組み合わせごとにカスタムメッセージを指定できます。
    | 例: "email.unique" => "このメールアドレスは既に登録されています。"
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'カスタムメッセージ',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | カスタムバリデーション属性
    |--------------------------------------------------------------------------
    |
    | 以下の言語行は、属性名を分かりやすい表示名に置き換えるために使われます。
    | 例: "email" => "メールアドレス" とすれば、メッセージ内の :attribute が
    | 「メールアドレス」と表示されます。
    |
    */

    'attributes' => [],

];
