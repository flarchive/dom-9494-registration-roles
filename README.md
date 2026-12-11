# Registration Roles – NuovaCaptur

Version 1.0.0 — release candidate package for validation before public distribution. MIT licensed. Independent implementation for Flarum 2.0.2–2.0.x (Composer constraint `~2.0.2`).

## Features

Users can select administrator-approved public custom groups during sign-up and in account settings. Optional single or multiple selection and required selection. Existing unrelated groups are preserved. No automatic suspension or migration from other extensions. Group names are administrator-defined and are not translated by this extension.

## Localization

Native Flarum locale resources for English, Italian, French, German, Spanish and Portuguese. English fallback for unsupported locales; language packs can supply additional translations using the `nuovacaptur-registration-roles` namespace. No external translation service is used. Backend messages use the server translator; confirm locale selection on registration and profile requests during testing.

## Local upgrade (test instance only)

Back up database and files. Disable the extension. Keep the beta source directory unchanged and extract this release to a separate directory. From the test Flarum root:

```sh
composer config repositories.regroles path "$HOME/extensions/registration-roles-1.0.0"
composer require nuovacaptur/registration-roles:1.0.0 --dry-run
composer require nuovacaptur/registration-roles:1.0.0
php flarum cache:clear
```

Enable the extension again. Existing settings and group assignments use the same keys and package ID as beta 1. Verify settings before opening registration.

## Validation and limitations

Beta 1 was manually tested on Flarum 2.0.2 with PHP 8.5 and MariaDB: registration, required selection, single/multiple choice, optional choice, profile updates and preservation of an unrelated group. This localized revision requires runtime retesting. API authorization, OAuth, third-party themes and extension compatibility are not fully tested. Only approve public groups that grant no extra privileges, including privileges from third-party extensions. Do not grant privileges to self-assignable groups later without reviewing existing memberships. Required selection is not enforced if no eligible groups exist. No security audit is claimed.

Run `php tests/parse.php` for isolated parser checks. Check API rejection of disallowed groups and updates to another account, locale switching, registration, group persistence and OAuth before production use.

## Rollback

Disable the extension, point `repositories.regroles` back to the original beta directory, require `nuovacaptur/registration-roles:0.1.0-beta.1`, clear cache and re-enable if needed. Group assignments remain in the database; restore the database backup if necessary.

## Distribution

The local archive has an explicit version for Composer path repositories. For Git-based publication remove the `version` field from composer.json (the separate publication archive already does this), commit the files, tag `v1.0.0` only after validation, and submit the repository to Packagist. See https://docs.flarum.org/extend/distribution/ and https://docs.flarum.org/extend/i18n/.
