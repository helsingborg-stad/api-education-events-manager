# API Internal Events Manager

> Working name. The final name is decided before production.

WordPress plugin that creates an API for internal offerings such as courses,
workshops and bookable activities for schools. It is built like
[api-event-manager](https://github.com/helsingborg-stad/api-event-manager) and
runs on a Municipio site.

## Data model

Post type `offering`, available at `/wp-json/wp/v2/offerings`.

Everything that should be filterable is a taxonomy, since the WordPress REST API
filters on taxonomies out of the box, e.g. `/wp/v2/offerings?school-form=12&subject=4`.

| Taxonomy        | Purpose                                      |
| --------------- | -------------------------------------------- |
| `offering-type` | Upcoming dates or on demand                  |
| `school-form`   | Target groups: preschool, after-school centre and school stages (F–3, 4–6, 7–9, upper secondary). Adapted school is part of each stage |
| `participants`  | With or without students                     |
| `staff-role`    | Teachers, school leaders, student health …   |
| `subject`       | Subjects and areas: compulsory school subjects, NO, SO and cross-curricular areas |
| `label`         | E.g. digital, limited number of seats        |
| `organization`  | Organizers                                   |

The remaining data are ACF fields, returned under `acf` in the REST response
(add `acf_format=standard` for formatted dates and term objects):

- **Presentation:** `images`, `video`, `url`
- **Place:** `attendancemode` (`offline`, `online`, `mixed`), `locationType`, `locationName`, `locationAddress`, `onlineAttendenceUrl`
- **Time:** `occasions` (`date`, `startTime`, `endTime`, `description`), `availabilityText`, `availableFrom`, `availableUntil` (when the offering runs), `bookableFrom`, `bookableUntil` (when it can be booked; empty means while it runs)
- **Registration:** `registrationDeadlines`, `registrationMethod`, `registrationUrl`, `registrationEmail`, `registrationInfo`
- **Price:** `isFree`, `pricesList` (`price`, `unit`, optional `priceLabel`), `priceInfo`

Fields that also exist in [api-event-manager](https://github.com/helsingborg-stad/api-event-manager) use the same names (`url`, `images`, `attendancemode`, `locationName`, `locationAddress`, `onlineAttendenceUrl`, `occasions`, `pricesList`), so the event mappers in schema.org-transformer can be reused.

Field groups live in `source/php/AcfFields/` and are loaded with
[acf-export-manager](https://github.com/helsingborg-stad/acf-export-manager).

## Development

Requires PHP 8.2 or newer and WPService 3.

```sh
composer install
composer test
composer php:lint
```

Translations:

```sh
composer make-pot && composer update-po && composer make-mo
```

### Test data

Seeds the pilot examples on a local site (replaces earlier seeded posts):

```sh
wp eval-file wp-content/plugins/api-internal-events-manager/scripts/seed-test-data.php --url=localhost:8080/pc/
```

## Deploy

Releases follow the same flow as
[api-sponsor-manager](https://github.com/helsingborg-stad/api-sponsor-manager).
Pushes to `main` and manual runs of **Publish Composer release** create
semantic-versioned releases from Git history (GitVersion). The workflow updates
the version in the plugin header, runs the tests and publishes
`api-internal-events-manager-<version>.zip`. Version commits do not trigger
another release.

The ZIP is for Composer, not direct WordPress installation. It contains the
runtime source and translations, but no `vendor/` directory: the consuming
project installs the PHP dependencies, so shared packages such as `wpservice`
are loaded once, in the same version as the theme. Load the project's Composer
autoloader before WordPress loads this plugin (municipio-deployment does this in
`wp-config.php`). A source checkout uses its own `vendor/autoload.php` after
`composer install`.

The package must be registered on Packagist. After a release, check that it is
indexed with `bash scripts/check_packagist_release.sh <version>`.

Release tooling tests:

```sh
python3 -m unittest discover -s scripts -p 'test_*.py'
```

## License

MIT
