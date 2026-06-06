<?php

function toAscii(string $str): string {
        return preg_replace('/[^a-zA-Z0-9]/', '', $str);
}
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['doi'])) {
    $doi = $_POST['doi'];
    require 'bib_api/metadata_vanilla.php';   
    require 'bib_api/get_url.php';

    
    $seek_data = fetchCrossRefData($doi);

// Check if the response data is an array and contains the 'message' key
if (is_array($seek_data) && isset($seek_data['message'])) {
    $metadata = $seek_data['message'];
    $issns = [];

    // Process ISSN data
    if (!empty($metadata['issn-type'])) {
        foreach ($metadata['issn-type'] as $issnType) {
            if ($issnType['type'] === 'electronic') {
                $issns[] = 'ESSN: ' . $issnType['value'];
            } else {
                $issns[] = $issnType['value'];
            }
        }
    } elseif (isset($metadata['ISSN'])) {
        $issns = $metadata['ISSN'];
    }

    // Initialize variables with default values
    $title = !empty($metadata['title']) ? $metadata['title'][0] : 'Title not available';
    $abstract = $metadata['abstract'] ?? 'Abstract not available.';
    $authors = $metadata['author'] ?? [];
    $journal = isset($metadata['container-title'][0]) ? ucfirst(ucwords($metadata['container-title'][0])) : '';
    $issn = $issns;
    $publisher = $metadata['publisher'] ?? '';
    $url = getFinalUrl("https://doi.org/" . $doi);
    $volume = $metadata['volume'] ?? '';
    $number = $metadata['issue'] ?? '';
    $pages = $metadata['page'] ?? '';
    $year = $metadata['created']['date-parts'][0][0] ?? '';
    $subject = $metadata['subject'] ?? [];
    $references = $metadata['reference'] ?? [];
    $affiliations = [];

    // Process references
    $formattedReferences = [];
    foreach ($references as $reference) {
        // Check if the reference has a 'unstructured' key
        if (isset($reference['unstructured'])) {
            // Add the 'unstructured' value directly to the formatted references array
            $formattedReferences[] = $reference['unstructured'];
        }
    }
    $referencesString = implode('<br><br>', $formattedReferences);
} else {
    // Handle the case when the 'message' key is not present in the response
    $title = 'Title not available';
    // Set other variables to default values or handle the error as needed
}

// Now you can use $title, $abstract, $authors, $journal, $issn, $publisher, $url, $volume, $number, $pages, $year, $subject, and $referencesString as needed.

    
    // Generate HTML table
    ob_start(); // Start output buffering
    ?>

    <div id="depositStatus" class="tabcontent">
        <div id="openaccess"><br><h3 style="text-align: center;">Wait for it...</h3><img src="loading_new.gif" style="width; 200px;display: block;margin-left: auto;margin-right: auto;"></div>
    </div>

    <div id="metadata" class="tabcontent">
        <h3 style="text-align: center;">Metadata</h3>
        <table border="1">
            <tbody>
                <tr>
                    <th>Field</th>
                    <th>Value</th>
                    <th>Action</th>
                </tr>
                <tr>
                    <td>Title</td>
                    <td><?php echo htmlspecialchars($title); ?></td>
                    <td><button onclick="copyToClipboard('<?php echo htmlspecialchars($title); ?>')">Copy to Clipboard</button></td>
                </tr>
              <tr>
                <td>Abstract</td>
                <td>
                    <?php
                    if (!empty($abstract)) {
                        // Remove unnecessary tags and clean up the abstract
                        $abstractCleaned = preg_replace('/<jats:title[^>]*>(.*?)<\/jats:title>/i', '', $abstract);
                        $abstractCleaned = str_replace(["<jats:p>", "</jats:p>", "<jats:sec>", "</jats:sec>","<jats:sup>","</jats:sup>"], "", $abstractCleaned);
                        echo htmlspecialchars($abstractCleaned);
                    } else {
                        $abstractCleaned = "Abstract not available.";
                    }
                    ?>
                </td>
                <td>
                    <button onclick="copyToClipboard('<?php echo htmlspecialchars($abstractCleaned); ?>')">Copy to Clipboard</button>
                </td>
            </tr>

            <?php foreach ($authors as $author): ?>
                <?php
                    $authorFamily = $author['family'] ?? '';
                    $authorGiven = $author['given'] ?? '';
                    $authorName = trim($authorFamily . ($authorGiven !== '' ? ', ' . $authorGiven : ''));

                    if ($authorName === '') {
                        $authorName = $author['name'] ?? '';
                    }

                    if ($authorName === '') {
                        continue;
                    }
                ?>
                <tr>
                    <td>Author</td>
                    <td><?php echo htmlspecialchars($authorName); ?></td>
                    <td><button onclick="copyToClipboard('<?php echo htmlspecialchars($authorName); ?>')">Copy to Clipboard</button></td>
                </tr>
            <?php endforeach; ?>
            
            <?php if (!empty($affiliations)): ?>
                    <?php foreach ($affiliations as $affiliation): ?>
                        <tr>
                            <td>Affiliation</td>
                            <td><?php echo htmlspecialchars($affiliation); ?></td>
                            <td>
                                <button onclick="copyToClipboard('<?php echo htmlspecialchars($affiliation); ?>')">Copy to Clipboard</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td>Affiliations</td>
                        <td>No affiliations available.</td>
                        <td></td>
                    </tr>
                <?php endif; ?>

            <tr>
                <td>Journal</td>
                <td><?php echo htmlspecialchars_decode($journal); ?></td>
                <td><button onclick="copyToClipboard('<?php echo htmlspecialchars_decode($journal); ?>')">Copy to Clipboard</button></td>
            </tr>

            <tr>
                <td>ISSN</td>
                <td>
                    <?php foreach ($issns as $key => $value): ?>
                        <?php echo htmlspecialchars($value); ?><?php if ($key !== count($issns) - 1) echo '; '; ?>
                    <?php endforeach; ?>
                    <?php
                     $issnString = implode('; ', $issns);
                    ?>
                </td>
                <td>
                    <button onclick="copyToClipboard('<?php echo htmlspecialchars($issnString); ?>')">Copy to Clipboard</button>
                </td>
            </tr>
        

            <tr>
                <td>Publisher</td>
                <td><?php echo htmlspecialchars($publisher); ?></td>
                <td><button onclick="copyToClipboard('<?php echo htmlspecialchars($publisher); ?>')">Copy to Clipboard</button></td>
            </tr>
            <tr>
                <td>URL</td>
                <td><?php echo htmlspecialchars($url); ?></td>
                <td><button onclick="copyToClipboard('<?php echo htmlspecialchars($url); ?>')">Copy to Clipboard</button></td>
            </tr>
            <tr>
                <td>Volume</td>
                <td><?php echo htmlspecialchars($volume); ?></td>
                <td><button onclick="copyToClipboard('<?php echo htmlspecialchars($volume); ?>')">Copy to Clipboard</button></td>
            </tr>
            <tr>
                <td>Number</td>
                <td><?php echo htmlspecialchars($number); ?></td>
                <td><button onclick="copyToClipboard('<?php echo htmlspecialchars($number); ?>')">Copy to Clipboard</button></td>
            </tr>
            <tr>
                <td>Pages</td>
                <td><?php echo htmlspecialchars($pages); ?></td>
                <td><button onclick="copyToClipboard('<?php echo htmlspecialchars($pages); ?>')">Copy to Clipboard</button></td>
            </tr>
            <tr>
                <td>Year</td>
                <td><?php echo htmlspecialchars($year); ?></td>
                <td><button onclick="copyToClipboard('<?php echo htmlspecialchars($year); ?>')">Copy to Clipboard</button></td>
            </tr>
            <tr>
                <td>DOI</td>
                <td><?php echo htmlspecialchars($doi); ?></td>
                <td><button onclick="copyToClipboard('<?php echo htmlspecialchars($doi); ?>')">Copy to Clipboard</button></td>
            </tr>
            <tr>
                <td>Subjects</td>
                <td><?php echo htmlspecialchars(implode('; ', $subject)); ?></td>
                <td><button onclick="copyToClipboard('<?php echo htmlspecialchars(implode('; ', $subject)); ?>')">Copy to Clipboard</button></td>
            </tr>
            
        
            </tbody>
        </table>
    </div>
    
    <div id="reference" class="tabcontent">
        <h3 style="text-align: center;">Reference</h3>
               <div style="margin: 25px 15%;">
                <?php echo $referencesString; ?>
                </div>
               
    </div>

 

    <?php
    $htmlTable = ob_get_clean(); // Get the buffered content and clean the buffer
    
       $response = [
        'htmlTable' => $htmlTable,
        'journal' => $journal,
        'doi' => $doi
    ];

    // Output JSON response
    header('Content-Type: application/json');
    echo json_encode($response);

   
}
?>
