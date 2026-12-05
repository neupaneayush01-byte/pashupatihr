# URL Migration & 301 Redirect Map

Every indexed legacy PHP URL is permanently redirected (`301 Moved Permanently`) to its clean, SEO-friendly Laravel route in `routes/web.php`.

| Legacy PHP URL | New Laravel URL | Route Name | HTTP Status |
|---|---|---|---|
| `/pashupatihr/public/home.php` / `/public/home.php` / `/home.php` | `/` | `home` | `301` -> `200` |
| `/pashupatihr/public/aboutus.php` / `/public/aboutus.php` | `/about-us` | `about` | `301` -> `200` |
| `/pashupatihr/public/vision&mission.php` / `/public/vision&mission.php` | `/vision-and-mission` | `vision-mission` | `301` -> `200` |
| `/pashupatihr/public/mesboard.php` / `/public/mesboard.php` | `/message-from-board` | `board-messages` | `301` -> `200` |
| `/pashupatihr/public/services.php` / `/public/services.php` | `/services` | `services` | `301` -> `200` |
| `/pashupatihr/public/countries.php` / `/public/countries.php` | `/countries` | `countries` | `301` -> `200` |
| `/pashupatihr/public/sector.php` / `/public/sector.php` | `/sectors` | `sectors` | `301` -> `200` |
| `/pashupatihr/public/documents.php` / `/public/documents.php` | `/documents` | `documents` | `301` -> `200` |
| `/pashupatihr/public/track.php` / `/public/track.php` | `/track` | `track` | `301` -> `200` |
| `/pashupatihr/public/contact.php` / `/public/contact.php` | `/contact` | `contact` | `301` -> `200` |
| `/pashupatihr/login.php` / `/login.php` | `/login` | `login` | `301` -> `200` |

## New SEO Endpoints & Pages
- `/management-team` (`team`)
- `/vacancies` (`vacancies.index`) & `/vacancies/{slug}` (`vacancies.show`)
- `/gallery` (`gallery`)
- `/privacy-policy` (`privacy`)
- `/pages/{slug}` (`pages.show`)
- `/sitemap.xml` (`sitemap`)
- `/robots.txt` (`robots`, disallows `/portal`)
