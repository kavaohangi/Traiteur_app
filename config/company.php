<?php

return [
    // Informations officielles de la société (centralisées).
    'name' => env('COMPANY_NAME', 'CHAMGAR'),
    'address' => env('COMPANY_ADDRESS', 'Lubumbashi'),
    'city' => env('COMPANY_CITY', 'Lubumbashi'),
    'phone' => env('COMPANY_PHONE', ''),
    'email' => env('COMPANY_EMAIL', ''),

    // Devise d'affichage principale.
    'currency' => env('COMPANY_CURRENCY', 'FC'),

    // Devise de saisie des prix (les montants sont stockés dans cette devise).
    'base_currency' => env('COMPANY_BASE_CURRENCY', 'USD'),

    // Taux de change par défaut (1 USD = X FC). Surchargé dynamiquement
    // par la valeur définie en base par l'administrateur (table settings).
    'default_exchange_rate' => (float) env('COMPANY_EXCHANGE_RATE', 2800),
];
