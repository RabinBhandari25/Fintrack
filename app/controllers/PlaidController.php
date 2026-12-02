
<?php

require_once __DIR__ . '/../../services/PlaidService.php';

class PlaidController
{
    public function createLinkToken(): void
    {
        // these are the data the Plaid API needs to return a link token
        $data = [
            'user' => [ 'client_user_id' => (string) $_SESSION['user_id'] ],
            'client_name' => 'FinTrack',
            'products' => ['transactions'],
            'country_codes' => ['CA', 'US'],
            'language' => 'en'
        ];

        $result = PlaidService::request(
            '/link/token/create',
            $data
        );

        echo json_encode([
            'link_token' => $result['link_token']
        ]);
    }
}
