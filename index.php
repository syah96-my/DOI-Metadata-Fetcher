<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DOI Metadata Fetcher</title>
    <script src="jquery-3.7.1.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        #container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        form {
            text-align: center;
        }

        label {
            font-weight: bold;
            margin-right: 10px;
        }

        input[type="text"] {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-right: 10px;
        }

        button {
            padding: 8px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        #loading {
            display: none;
            text-align: center;
            margin-top: 20px;
        }

        #result {
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
        
        .tabs {
            display: none;
            justify-content: center;
            margin-top: 20px; /* Add margin to create space between the tabs and other content */
        }
        
        .tablinks {
            padding: 8px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin: 0 10px; /* Add margin to create space between the buttons */
        }
        
        .tablinks:hover {
            background-color: #0056b3;
        }
        
    </style>
</head>
<body>
    <div id="container">
        <h1>DOI Metadata Fetcher</h1>
        <form id="searchForm">
            <label for="doiInput">Enter DOI:</label>
            <input type="text" id="doiInput" name="doi">
            <button type="submit">Search</button>
        </form>

        <div id="loading"><div id="countdown">Sending request...</div><br><img src="loading_new.gif" style="width; 200px"></div>
         <div class="tabs">
        <button class="tablinks" onclick="openTab(event, 'depositStatus')">Deposit Status</button>
        <button class="tablinks" onclick="openTab(event, 'metadata')">Metadata</button>
        <button class="tablinks" onclick="openTab(event, 'reference')">Reference</button>
        </div>

        <div id="result"></div>
        <br>
        <div id="copyright" align="center">&copy; 2024 DOI Finder</div>
        
    </div>
    
    <script>
        (function(){
        	let cpr = document.getElementById("copyright");
        	cpr.innerHTML = "&copy; "+new Date().getFullYear()+" DOI Finder - All Rights Reserved.";
        	cpr.innerHTML += "<br/>Last Updated : "+document.lastModified;
        })();
        </script>

    <script>
$(document).ready(function () {
    $('#searchForm').submit(function (event) {
        event.preventDefault(); // Prevent default form submission
        var doi = $('#doiInput').val();
        $('#loading').show(); // Show loading animation
        $('#result').hide();
        $('.tabs').hide();

        // Estimate loading time as .. seconds
        var estimatedLoadingTime = Math.floor(Math.random() * (12 - 5 + 1)) + 5;
        var countdownInterval = setInterval(function() {
            estimatedLoadingTime--;
            if (estimatedLoadingTime <= 0) {
                clearInterval(countdownInterval);
                $('#countdown').text('Loading...');
            } else {
                $('#countdown').text('Estimated process time: ' + estimatedLoadingTime + ' seconds');
            }
        }, 1000);

        // AJAX request to fetch JSON data
        var ajaxTimeout = setTimeout(function() {
            clearInterval(countdownInterval); // Clear the countdown interval
            $('#countdown').text('Susah pula nak cari. Harap bersabar.');
            
        }, 30000); // Set timeout for 30 seconds

        $.ajax({
            url: 'doi_fetcher.php', // Replace with your PHP page URL
            type: 'POST',
            dataType: 'json',
            data: {doi: doi},
            success: function (response) {
                clearInterval(countdownInterval); // Clear the countdown interval
                clearTimeout(ajaxTimeout); // Clear the AJAX timeout
                
                $('#result').html(response.htmlTable); // Set the HTML content to #result
                $('#result').show();
                $('.tabs').css('display', 'flex');
                $('#loading').hide(); // Hide loading message after successful response
                $('#depositStatus').hide(); // Hide tab depo
                $('#reference').hide(); // Hide tab depo
                var journal = response.journal;
                   $.ajax({
                    url: 'oa_route.php',
                    type: 'POST',
                    dataType: 'html',
                    data: {
                        journal: journal,
                        doi: doi
                    },
                    success: function (openAccessResponse) {
                        $('#openaccess').html(openAccessResponse); // Update the value of #openaccess
                    },
                    error: function (xhr, status, error) {
                        console.error('Error fetching open access information:', error);
                    }
                });
            },
            error: function(xhr, status, error) {
                clearInterval(countdownInterval); // Clear the countdown interval on error
                clearTimeout(ajaxTimeout); // Clear the AJAX timeout on error
                $('#loading').show(); // Hide loading message on error
                $('#countdown').html('An error occurred while fetching data. Please <a href="#" id="retryLink">retry</a>.');
                $('#retryLink').click(function(event) {
                    event.preventDefault();
                     $('#searchForm').submit(); 
                    // Not sure
                });
                console.error(xhr, status, error); // Log the error to the console
            }
        });
    });
});

    </script>
    
       <script>
        function openTab(evt, tabName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tabcontent");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tablinks");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(tabName).style.display = "block";
            evt.currentTarget.className += " active";
        }
    </script>
    
    <script>
        function copyToClipboard(text) {
            var textarea = document.createElement("textarea");
            textarea.value = text;
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand("copy");
            document.body.removeChild(textarea);
            alert("Copied to clipboard");
        }
    </script>
</body>
</html>
