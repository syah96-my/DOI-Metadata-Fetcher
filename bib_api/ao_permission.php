<?php
function fetchBestPermission($doi) {
    // API endpoint
    $apiUrl = 'https://bg.api.oa.works/permissions/'.$doi;

    // Make a GET request to the API
    $response = file_get_contents($apiUrl);

    // Check if the response is successful
    if ($response !== false) {
        // Parse the JSON response
        $responseData = json_decode($response, true);

        // Check if the response data contains the key 'best_permission'
        if (isset($responseData['best_permission'])) {
            // Extract the values 'can_archive' and 'version' under 'best_permission'
            $canArchive = $responseData['best_permission']['can_archive'] ?? null;
            $version = $responseData['best_permission']['version'] ?? null;

            // Return an associative array containing the extracted values
            return [
                'can_archive' => $canArchive,
                'version' => $version
            ];
        } else {
            // Return null if 'best_permission' key is not found
            return null;
        }
    } else {
        // Return null if the API request fails
        return null;
    }
}

?>
