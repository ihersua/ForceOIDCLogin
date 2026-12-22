# ForceOIDCLogin

[![License: GPL v3](https://img.shields.io/badge/License-GPLv3-blue.svg)](LICENSE)

## Description
**ForceOIDCLogin** is a Matomo plugin that enforces exclusive authentication through OpenID Connect (OIDC), disabling the standard username and password login. This plugin is ideal for organizations implementing centralized identity management and Single Sign-On (SSO) solutions.

This plugin integrates with [RebelOIDC](https://plugins.matomo.org/RebelOIDC).

Make sure `Disable direct login url` is unchecked.

## Compatibility

Version 6.x targets Matomo 6 (including betas from `6.0.0-b1`) and requires PHP 8.1 or later. For Matomo 5, use ForceOIDCLogin 0.2.x.

An active, configured RebelOIDC version compatible with Matomo 6 is also required. Updating ForceOIDCLogin does not make an older RebelOIDC release compatible. The OIDC redirect and login of ForceOIDCLogin 6.0.0 were [reported to work](https://github.com/ihersua/ForceOIDCLogin/issues/2) with Matomo 6.0.1 and RebelOIDC 6.0.1. The emergency login of 6.1.0 was tested with Matomo 6.0.1.

The Matomo requirements follow the [official migration guide](https://developer.matomo.org/guides/migrate-matomo-5-to-6).

Before deploying this version, verify the following in a Matomo 6 test installation:

- An anonymous visit redirects to the configured OIDC provider.
- The OIDC callback completes login without a redirect loop.
- Authenticated users can navigate Matomo without being redirected.
- Logout and subsequent login work as expected.
- `index.php?module=Login&action=login&normal=1` displays the standard login form, and a local Matomo user can log in with it.
- Any API calls and public routes used by your installation behave as required; this plugin redirects anonymous dispatched requests unless they target RebelOIDC or include the bypass parameter.

---

## 🚀 Features

- Forces all users to authenticate via OIDC (e.g., Azure AD, Google, Okta).
- Prevents access to the standard Matomo login form.
- Provides an emergency login bypass using a URL parameter (`?normal=1`), which can be disabled in the plugin settings.
- Lightweight and easy to integrate.

---

## 📦 Installation

1. Upload the plugin to your Matomo `plugins/` directory:

   ```bash
   unzip ForceOIDCLogin.zip -d plugins/
   ```

2. Activate the plugin:

   ```bash
   ./console plugin:activate ForceOIDCLogin
   ```

---

## ⚙️ Configuration

- Ensure your OIDC plugin (only tested with **RebelOIDC**) is properly configured.
- Add the correct **redirect URI** in your Identity Provider (IdP):

  ```
  https://<your-matomo-domain>/index.php?module=RebelOIDC&action=callback&provider=oidc
  ```

- To bypass the forced OIDC login and access the standard login form, use:

  ```
  https://<your-matomo-domain>/index.php?module=Login&action=login&normal=1
  ```

  This bypass is enabled by default. To disable it, uncheck **Allow emergency login with normal=1** in *Administration > System > General settings > ForceOIDCLogin*. The address then redirects to OIDC like any other.

  If the bypass is disabled and the OIDC provider stops working, nobody can log in. You can enable it again from the server in `config/config.ini.php`, which takes precedence over the value saved in the interface:

  ```ini
  [ForceOIDCLogin]
  allowNormalLogin = 1
  ```

  The form is submitted with `normal=1` in its URL as well, so local Matomo users can log in with their password. The "Lost your password?" flow is not covered by the bypass and still redirects to OIDC.

---

## 🛡️ Security Considerations

- Disable the `?normal=1` bypass in the plugin settings if you do not need it.
- Otherwise, limit the use of the `?normal=1` bypass to specific IP addresses using web server rules or additional security layers.
- Such a rule must cover both GET and POST requests and match the decoded parameter name, since `%6Eormal=1` is equivalent to `normal=1`. The bypass is only accepted in the query string, never in a POST body.
- Without the bypass parameter, anonymous visitors can only reach RebelOIDC and the static CSS/JavaScript files that the login page needs.
- Monitor Matomo access logs for usage of the `?normal` parameter.
- Ensure the `RebelOIDC` plugin is always active to maintain proper login functionality.

---

## 📝 Release Notes

See [CHANGELOG.md](CHANGELOG.md).

---

## 📚 License

This project is licensed under the [GNU General Public License v3.0 (GPL-3.0)](LICENSE).
