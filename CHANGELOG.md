# Changelog

## 0.2.0

### Added

- New setting **Allow emergency login with normal=1**, enabled by default. When it is disabled, `?normal=1` redirects to the OIDC provider like any other address. `allowNormalLogin = 1` under `[ForceOIDCLogin]` in `config/config.ini.php` overrides it, to recover access if the OIDC provider fails.
- English and Spanish texts for the setting.

### Fixed

- The emergency login (`?normal=1`) redirected to the OIDC provider when the form was submitted, so nobody could log in with it ([#2](https://github.com/ihersua/ForceOIDCLogin/issues/2)).
- The emergency login page was displayed without styles, because its CSS and JavaScript were redirected too.

### Upgrade notes

- The emergency login now accepts passwords. If you do not need it, disable it in the plugin settings, or restrict it by IP as described in the README.
- "Lost your password?" still redirects to the OIDC provider.

## 0.1.2

- Fixed a missing comma in `plugin.json` ([#1](https://github.com/ihersua/ForceOIDCLogin/issues/1)).
