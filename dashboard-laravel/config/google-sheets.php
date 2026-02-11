<?php

return [
    'client_id' => env('GOOGLE_SHEETS_CLIENT_ID'),
    'client_secret' => env('GOOGLE_SHEETS_CLIENT_SECRET'),
    'redirect_uri' => env('GOOGLE_SHEETS_REDIRECT_URI', env('APP_URL') . '/api/integrations/sheets/callback'),
];
