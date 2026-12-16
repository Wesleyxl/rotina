<?php

return [

    /*
    | Segredo HMAC dos access tokens. Se JWT_SECRET estiver vazio, usa APP_KEY.
    */
    'secret' => env('JWT_SECRET') ?: env('APP_KEY'),

    'algo' => 'HS256',

    /*
    | Vida do access token, em minutos. Curta de propósito: o app renova com o refresh token.
    */
    'access_ttl' => (int) env('JWT_ACCESS_TTL', 15),

    /*
    | Vida do refresh token, em minutos.
    | 0 = não expira. A sessão só cai no logout ou se o refresh for revogado.
    | Cada refresh bem-sucedido emite outro token e descarta o anterior.
    */
    'refresh_ttl' => (int) env('JWT_REFRESH_TTL', 0),

    /*
    | Segundos em que um refresh já rotacionado ainda é aceito.
    | Cobre retry duplicado do app sem derrubar a sessão.
    | Fora dessa janela, reutilizar o token antigo revoga a sessão.
    */
    'refresh_reuse_grace' => (int) env('JWT_REFRESH_REUSE_GRACE', 60),

    'leeway' => (int) env('JWT_LEEWAY', 0),

];
