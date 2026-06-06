<?php
function fetchCrossRefData($doi) {
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://api.crossref.org/works/{$doi}",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_CONNECTTIMEOUT => 10, // Timeout in seconds
        CURLOPT_TIMEOUT => 30, // Total timeout in seconds
    ]);
    
    $response = curl_exec($curl);
    $err = curl_error($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);

    if ($err) {
        return "cURL Error: " . $err;
    } elseif ($httpCode !== 200) {
        return "HTTP Error: " . $httpCode;
    } else {
        $data = json_decode($response, true);
        return $data;
    }
}
?>