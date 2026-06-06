<?php
function fetchUnpaywallData($doi) {
    $configPath = __DIR__ . '/config.php';
    $config = is_file($configPath) ? require $configPath : [];
    $email = getenv('UNPAYWALL_EMAIL') ?: ($config['unpaywall_email'] ?? '');

    if ($email === '') {
        return ['error' => 'Unpaywall email is not configured'];
    }

    // URL of the Unpaywall API
    $apiUrl = "https://api.unpaywall.org/" . rawurlencode($doi) . "?email=" . rawurlencode($email);
    
    // Initialize cURL session
    $curl = curl_init();

    // Set cURL options
    curl_setopt_array($curl, array(
        CURLOPT_URL => $apiUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "GET",
        CURLOPT_HTTPHEADER => array(
            "Content-Type: application/json"
        ),
    ));

    // Execute cURL request
    $response = curl_exec($curl);

    // Check for errors
    if(curl_errno($curl)){
        return ['error' => curl_error($curl)];
    }
    
    // Close cURL session
    curl_close($curl);

    // Decode JSON response
    $decodedResponse = json_decode($response, true);

    // Check if response is valid
    if ($decodedResponse === null) {
        return ['error' => 'Invalid JSON response'];
    } else {
        // Extract desired information
        $extractedData = [
            'is_oa' => $decodedResponse['is_oa'] ?? null,
            'oa_status' => $decodedResponse['oa_status'] ?? null,
            'best_oa_location' => $decodedResponse['best_oa_location'] ?? null
        ];
        
        return $extractedData;
    }
}

// Example usage
//$doi = "10.9755/ejfa.2022.v34.i5.2859";
//$result = fetchUnpaywallData($doi);

// Check for errors
//if (isset($result['error'])) {
//    echo "Error: " . $result['error'];
//} else {
    // Process the result
//    print_r($result);
//}


/// nnt cr best oa location
?>
