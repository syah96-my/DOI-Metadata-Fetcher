
<?php
function toAscii(string $str): string {
        return preg_replace('/[^a-zA-Z0-9]/', '', $str);
}
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['doi']) && isset($_POST['journal'])) {
    // Extract POST data
    $doi = $_POST['doi'];
    $journal_raw = htmlspecialchars_decode($_POST['journal']);
    
    require 'bib_api/sherpaRomeo.php';
    require 'bib_api/get_url.php';
    require 'bib_api/ao_permission.php';
    require 'bib_api/unpaywall.php';
    
    $sherparome =  fetchSherpaRomeoData($journal_raw);
    $deposit = fetchBestPermission($doi);
    $oa_status= fetchUnpaywallData($doi);
       
       $sherpa_journal = $sherparome['journal'] ?? null;
       $sherpa_publisher = $sherparome['publisher'] ?? null;
       $sherpa_issn = $sherparome['issn'] ?? null;
       $pub_type = $sherparome['pub_type'] ?? null;
       $SRurl = $sherparome['SRurl'] ?? null;
       $srNote = $sherparome['srNote'] ?? null;
       $oaInfo = $sherparome['oaInfo'] ?? null;
       $sherpa_error = $sherparome['error'] ?? null;
       
        if ($oa_status !== null && !isset($oa_status['error'])) {
            $oa_type = $oa_status['oa_status'] ?? "Data not Found";
            $oa_pdf = $oa_status['best_oa_location']['url_for_pdf'] ?? "PDF not Found";
        } else {
            $oa_type = $oa_status['error'] ?? "Data not Found";
            $oa_pdf = "PDF not Found";
        }
        
        if ($deposit !== null) {
            $deposit_status = $deposit['can_archive'] ? 'true' : 'false';
            $deposit_version = $deposit['version'];
        } else {
            $deposit_status = "Data not Found";
            $deposit_version = "Data not Found";
        }
        
    ob_start(); // Start output buffering
    ?>

        <h3 style="text-align: center;">Deposit Status</h3>
        <table border="1">
            <tbody>
                <tr>
                    <th>Field</th>
                    <th>Value</th>
                </tr>
                 <tr>
                    <td colspan="2">Sherpa Romeo</td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td><?php echo htmlspecialchars($sherpa_error ?? 'Configured'); ?></td>
                </tr>
                <tr>
                    <td>Journal</td>
                    <td><?php echo htmlspecialchars($sherpa_journal); ?></td>
                </tr>
                <tr>
                    <td>Publisher</td>
                    <td><?php echo htmlspecialchars($sherpa_publisher); ?></td>
                </tr>
                    <tr>
                    <td>Publisher Type</td>
                    <td><?php echo htmlspecialchars($pub_type); ?></td>
                </tr>
                    <tr>
                    <td>ISSN</td>
                    <td><?php echo htmlspecialchars($sherpa_issn); ?></td>
                </tr>
                <tr>
                    <td>URL</td>
                    <td><a href="<?php echo htmlspecialchars($SRurl); ?>" target="_blank"><?php echo htmlspecialchars($SRurl); ?></a></td>
                </tr>

                <tr>
                    <td>OA Status<br>*For published version</td>
                    <td>
                        <?php
                        if ($oaInfo === 0) {
                            echo 'No record';
                        } elseif ($oaInfo === 1) {
                            echo '<p style="color: green;"><span>&#10004;</span> Anyone</p>';
                        } elseif ($oaInfo === 2) {
                            echo '<p style="color: orange;"><br><span>&#10071;</span> Repository Staff Only (Need to Double Check)</p>';
                        } elseif ($oaInfo === 3) {
                            echo '<p style="color: red;"><span>&#10060;</span> Repository Staff Only</p>';
                        } else {
                            echo '<p><br> No data in SherpaRomeo</p>';
                        }
                        ?>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">Open Access Check</td>
                                   <tr>
                    <td>Deposit Ver. Recommendation</td>
                    <td><?php echo htmlspecialchars($deposit_version); ?></td>
                </tr>
                               <tr>
                    <td>Open Access Type</td>
                    <td><?php echo htmlspecialchars($oa_type); ?></td>
                </tr>
                               <tr>
                    <td>PDF</td>
               
                     <td><a href="<?php echo htmlspecialchars($oa_pdf); ?>" target="_blank"><?php echo htmlspecialchars($oa_pdf); ?></a></td>
                </tr>
                </tr>
             </tbody>
        </table>

    <?php
    $htmlTable = ob_get_clean(); // Get the buffered content and clean the buffer

    echo $htmlTable; // Return the HTML table
}
?>
