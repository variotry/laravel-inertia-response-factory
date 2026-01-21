<?php

return [
    // ハッシュ変換後の文字列の長さ
    'hash_length' => env('VT_INERTIA_RESPONSE_FACTORY_HASH_LENGTH', 12 ),

    // コンポーネント名のハッシュ化を有効にするかどうか
    'enable_hash' => env ('VT_INERTIA_RESPONSE_FACTORY_ENABLE_HASH', true ),

    // vite dev環境ではハッシュ化を無効にするかどうか
    'disable_hash_on_vite_dev' => env ('VT_INERTIA_RESPONSE_FACTORY_DISABLE_HASH_ON_VITE_DEV', true )
];