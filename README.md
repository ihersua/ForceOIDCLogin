# ForceOIDCLogin

[![License: GPL v3](https://img.shields.io/badge/License-GPLv3-blue.svg)](LICENSE)

## Description
**ForceOIDCLogin** is a Matomo plugin that enforces exclusive authentication through OpenID Connect (OIDC), disabling the standard username and password login. This plugin is ideal for organizations implementing centralized identity management and Single Sign-On (SSO) solutions.

This plugin integrates with [RebelOIDC](https://plugins.matomo.org/RebelOIDC).

Make sure `Disable direct login url` is unchecked.

## Compatibility

Version 6.x targets Matomo 6 (including betas from `6.0.0-b1`) and requires PHP 8.1 or later. For Matomo 5, use ForceOIDCLogin 0.1.2.

An active, configured RebelOIDC version compatible with Matomo 6 is also required. Updating ForceOIDCLogin does not make an older RebelOIDC release compatible. End-to-end compatibility with Matomo 6 and RebelOIDC has not yet been verified.

The Matomo requirements follow the [official migration guide](https://developer.matomo.org/guides/migrate-matomo-5-to-6).

Before deploying this version, verify the following in a Matomo 6 test installation:

- An anonymous visit redirects to the configured OIDC provider.
- The OIDC callback completes login without a redirect loop.
- Authenticated users can navigate Matomo without being redirected.
- Logout and subsequent login work as expected.
- `index.php?module=Login&action=login&normal=1` displays the standard login form.
- Any API calls and public routes used by your installation behave as required; this plugin redirects anonymous dispatched requests unless they target RebelOIDC or include the bypass parameter.

---

## 🚀 Features

- Forces all users to authenticate via OIDC (e.g., Azure AD, Google, Okta).
- Prevents access to the standard Matomo login form.
- Provides an emergency login bypass using a URL parameter (`?normal=1`).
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

---

## 🛡️ Security Considerations

- Limit the use of the `?normal=1` bypass to specific IP addresses using web server rules or additional security layers.
- Monitor Matomo access logs for usage of the `?normal` parameter.
- Ensure the `RebelOIDC` plugin is always active to maintain proper login functionality.

---

## 📚 License

This project is licensed under the [GNU General Public License v3.0 (GPL-3.0)](LICENSE).
