<?php

namespace App\Services;

use App\Models\GoogleSheetsConnection;
use Google\Client;
use Google\Service\Sheets;

class GoogleSheetsService
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client();
        $this->client->setClientId(config('google-sheets.client_id'));
        $this->client->setClientSecret(config('google-sheets.client_secret'));
        $this->client->setRedirectUri(config('google-sheets.redirect_uri'));
        $this->client->addScope(Sheets::SPREADSHEETS_READONLY);
    }

    /**
     * Get the auth URL for Google OAuth.
     */
    public function getAuthUrl(): string
    {
        return $this->client->createAuthUrl();
    }

    /**
     * Fetch data from a specific sheet.
     */
    public function fetchSheetData(GoogleSheetsConnection $connection, string $range)
    {
        $this->client->setAccessToken($connection->access_token);

        if ($this->client->isAccessTokenExpired()) {
            $newToken = $this->client->fetchAccessTokenWithRefreshToken($connection->refresh_token);
            $connection->update([
                'access_token' => $newToken['access_token'],
                'expires_at' => now()->addSeconds($newToken['expires_in']),
            ]);
        }

        $service = new Sheets($this->client);
        $response = $service->spreadsheets_values->get($connection->sheets_id, $range);

        return $response->getValues();
    }
}
