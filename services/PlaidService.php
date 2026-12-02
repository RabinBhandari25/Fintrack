<?php

class PlaidService{

    /**
     * the method request will be used to talk to the Plaid API
     * 
     * Instead of using curl everytime we need to communicate we will use this
     * since there is a endpoint parameter we can communinate with different parts from same function
     * 
     * and the function sends a HTTP POST request and returns a result
     * 
     * The Plaid API sends a HTTP response
     * and we return the body of the response
     * 
     * the returned data depends on the end point
     * 
     * /link/token/create => returns where user can select a bank
     * 
     * /item/public_token/exchange => access_token, item_id
     * 
     * and many more (.. to be continued)
     * 
     * 
     */
    public static function request (
        string $endpoint,
        /**
         * endpoint is like a a specific path
         * 
         * normally the path can be "https://sandbox.plaid.com"
         * but with endpoint we navigate through the file structure 
         */
        array $data
        // data will the information we send to plaid in the http body
    ):array{
        $config = require __DIR__ . "/../config/plaid_config.php";

        $data['client_id'] = $config['client_id'];
        $data['secret'] = $config['secret'];

        $url = $config['base_url'] . $endpoint;
        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            // above allows POST over HTTP
            CURLOPT_RETURNTRANSFER => true,
            // returns the data as a string instead of displaying
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json'
            ],

            CURLOPT_POSTFIELDS => json_encode($data),
            // specifies the data to be send inside the HTTP header
            CURLOPT_CONNECTTIMEOUT => 10,

            CURLOPT_TIMEOUT => 30,

            CURLOPT_SSL_VERIFYPEER => true,
            //ensures the server provide a valid certificate 

            CURLOPT_SSL_VERIFYHOST => 2
        ]);


        $response = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        // stores the HTTP response code

        $error = curl_error($ch);

        curl_close($ch);

        if ($response === false) {
            error_log('Plaid connection error: ' . $error);
            throw new RuntimeException('Connection failed.');
        }

        $result = json_decode($response, true);

        if ($status !== 200 || !is_array($result)) {

            error_log(
                'Plaid error: ' .
                ($result['error_code'] ?? 'UNKNOWN')
            );

            throw new RuntimeException('Plaid request failed.');
        }

        return $result;
    }
}

?>