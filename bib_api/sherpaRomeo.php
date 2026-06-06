<?php

function fetchSherpaRomeoData($journal_raw) {
    $configPath = __DIR__ . '/config.php';
    $config = is_file($configPath) ? require $configPath : [];
    $srApiKey = getenv('SHERPA_ROMEO_API_KEY') ?: ($config['sherpa_romeo_api_key'] ?? '');

    if ($srApiKey === '') {
        return ['error' => 'Sherpa Romeo API key is not configured'];
    }

    $srApiUrl = "https://v2.sherpa.ac.uk/cgi/retrieve_by_id?item-type=publication&api-key=" . urlencode($srApiKey) . "&format=Json&identifier=" . urlencode($journal_raw);
    $srResponse = file_get_contents($srApiUrl);
    if ($srResponse === false) {
            $error_SR = "Journal Not Available in SherpaRomeo";
             return ['error' => $error_SR];
    } else {
        $SRjson = json_decode($srResponse, true);
        if ($SRjson === null) {
            $error_SR = "Metadata Not Available in SherpaRomeo";
            return ['error' => $error_SR];
        } else {
            if (isset($SRjson['items']) && is_array($SRjson['items'])) {
                $firstItem = $SRjson['items'][0];
                
                if (isset($firstItem['title'])) {
                        $SRtitle = $firstItem['title'][0]['title']; // Accessing the first object in the 'title' array
                        $sherpa_title= $firstItem['title'][0]['title'];
                    } else {
                        $SRtitle = "Title Not Available";
                    }
                } else {
                    $SRtitle = "No items found";
                }
            $SRtitle = toAscii($SRtitle, false);
            $journal_raw = toAscii($journal_raw, false);
            if(strtolower($SRtitle) === strtolower($journal_raw)){
                $SRpublisher = isset($SRjson['items'][0]['publishers'][0]['publisher']['name'][0]['name']) ? $SRjson['items'][0]['publishers'][0]['publisher']['name'][0]['name'] : null;
                $publisher_type = isset($SRjson['items'][0]['publishers'][0]['relationship_type']) ? $SRjson['items'][0]['publishers'][0]['relationship_type'] : null;
                $SRuri = isset($SRjson['items'][0]['system_metadata']['uri']) ? $SRjson['items'][0]['system_metadata']['uri'] : null; 
                $SRissn = null;
                $SReissn = null;
                foreach (($SRjson['items'][0]['issns'] ?? []) as $issnData) {
                    if (($issnData['type'] ?? '') === 'print') {
                        $SRissn = isset($issnData['issn']) ? $issnData['issn'] : null;
                    } elseif (($issnData['type'] ?? '') === 'electronic') {
                        $SReissn = isset($issnData['issn']) ? $issnData['issn'] : null;
                    }
                }
                $openAccessNotes = [];
                if (isset($SRjson['items'][0]['publisher_policy'])) {
                    foreach ($SRjson['items'][0]['publisher_policy'] as $policy) {
                        if (isset($policy['internal_moniker'])) {
                            $openAccessNotes[] = $policy['internal_moniker'];
                        }
                    }
                }
                $permittedOA = [];
                $additionalOAFee = [];
                $prerequisitesExist = [];
                  foreach (($SRjson['items'][0]['publisher_policy'] ?? []) as $policy) {
                                    foreach (($policy['permitted_oa'] ?? []) as $permitted) {
                                        // Check if the article version is 'published'
                                        if (isset($permitted['article_version']) && is_array($permitted['article_version'])) {
                                           
                                              if (in_array('published', $permitted['article_version'])) {
                                                // Get the unique key for this published article version
                                                $publishedKey = 'published_' . count($permittedOA);
                                                
                                                // Store the permitted OA type and additional OA fee
                                                $permittedOA[$publishedKey] = $permitted['type'] ?? null;
                                                $additionalOAFee[$publishedKey] = $permitted['additional_oa_fee'] ?? 'no';
                                             
                                                
                                                if (isset($permitted['prerequisites']) && !empty($permitted['prerequisites'])) {
                                                    // Collect the IDs of prerequisites for this permitted OA type
                                                    foreach ($permitted['prerequisites']['prerequisites_phrases'] as $prerequisite_phrase) {
                                                        $getprerequisitesPhrase = $prerequisite_phrase['value'];
                                                        $prerequisitesExist[$publishedKey][] = $getprerequisitesPhrase;
                                                    }
                                                }else {
                                                    // If no prerequisites exist, mark it as empty
                                                    $prerequisitesExist[$publishedKey] = [];
                                                }
                                            }
                                        }
                                    }
                                }
                if ($sherpa_title !== null) {$journal = $sherpa_title;}else{$journal = null;}
                if ($SRpublisher !== null) {$publisher = $SRpublisher;}else{$publisher = null;}
                if ($SRuri !== null) {$SRurl = $SRuri;} else {$SRurl = null;}
                if ($publisher_type !== null) {$pub_type = $publisher_type;}else{$pub_type = "null";}
                if (!empty($openAccessNotes)) {$srNote = "";foreach ($openAccessNotes as $note) {$srNote .= $note . "|";}} else {$srNote = null;}
                if (!empty($SRissn) && !empty($SReissn)) {$issn = $SRissn . "; ESSN: " . $SReissn;} elseif (!empty($SRissn)) {$issn = $SRissn;} elseif (!empty($SReissn)) {$issn = $SReissn;} else {$issn = null;}
                if ($SRtitle === "TitleNotAvailable") {
                    $oaInfo = 0;
                } elseif (empty($permittedOA)) {
                    $oaInfo = 3;
                } else {
                    $oaInfo = 1;
                    foreach ($permittedOA as $key => $oa) {
                        $hasPrerequisites = !empty($prerequisitesExist[$key]);
                    if ($additionalOAFee[$key] === "yes" || $hasPrerequisites) {
                        $oaInfo = 2;
                    }
                        if ($oaInfo === 2) {
                            break;
                        }
                    }
                }
                return [
                    'error' => null,
                    'journal' => $journal,
                    'issn' => $issn,
                    'publisher' => $publisher,
                    'SRurl' => $SRurl,
                    'pub_type' => $pub_type,
                    'srNote' => $srNote,
                    'oaInfo' => $oaInfo
                ];
            }else{
                $error_SR = "Journal Title Not Match in SherpaRomeo";
                return ['error' => $error_SR];
            }
        }
    }
}


?>
