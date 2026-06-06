# DOI Finder

DOI Finder is a small PHP tool that fetches article metadata and references from Crossref, then checks deposit and open-access status through Sherpa Romeo, OA Works, and Unpaywall.

## Features

- Fetch metadata from Crossref.
- Display Crossref references in a separate tab.
- Check deposit status using Sherpa Romeo and OA Works.
- Check open-access status using Unpaywall.

## Screenshots

![DOI Finder metadata view](screenshots/Screenshot%202026-06-06%20202950.png)

![DOI Finder deposit status view](screenshots/Screenshot%202026-06-06%20202956.png)

![DOI Finder reference view](screenshots/Screenshot%202026-06-06%20203002.png)

## Setup

1. Copy `bib_api/config.example.php` to `bib_api/config.php`.
2. Add your local credentials:

```php
<?php

return [
    'sherpa_romeo_api_key' => 'your-sherpa-romeo-api-key',
    'unpaywall_email' => 'you@example.com',
];
```

You can also use environment variables:

```text
SHERPA_ROMEO_API_KEY=your-sherpa-romeo-api-key
UNPAYWALL_EMAIL=you@example.com
```

## Run Locally

Place this folder in a PHP-enabled web server directory and open:

```text
http://localhost/tools/doi_finder/
```

## GitHub Safety

The real `bib_api/config.php` file is ignored by Git so API keys and personal email addresses are not committed.

## Third-Party Credits

This project includes jQuery 3.7.1, licensed under the MIT License by the OpenJS Foundation and other contributors.

It also connects to Crossref, Sherpa Romeo, OA Works, and Unpaywall APIs. See [THIRD_PARTY_NOTICES.md](THIRD_PARTY_NOTICES.md) for details.

## License

This project is licensed under CC BY-NC-SA 4.0. See [LICENSE](LICENSE).
