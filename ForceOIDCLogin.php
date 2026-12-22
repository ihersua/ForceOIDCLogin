<?php
namespace Piwik\Plugins\ForceOIDCLogin;

use Piwik\Container\StaticContainer;
use Piwik\Piwik;
use Piwik\SettingsPiwik;
use Piwik\Url;

class ForceOIDCLogin extends \Piwik\Plugin
{
    /**
     * Static CSS/JS endpoints the login page needs in order to render. They expose no report data.
     */
    private const LOGIN_PAGE_ASSETS = ['getCss', 'getCoreJs', 'getNonCoreJs', 'getUmdJs', 'getPluginUmdJs'];

    public function registerEvents()
    {
        return [
            'Request.dispatch' => 'forceOidcEverywhere',
            'Request.dispatch.end' => 'keepBypassOnLoginForm',
        ];
    }

    public function forceOidcEverywhere($module, $action = null)
    {
        $isLoggedIn = Piwik::getCurrentUserLogin() !== 'anonymous';

        // Detect if we're already in the OIDC flow to avoid redirect loops
        $isOidcFlow = ($module === 'RebelOIDC');

        $isLoginPageAsset = $module === 'Proxy' && in_array($action, self::LOGIN_PAGE_ASSETS, true);

        if (!$isLoggedIn && !$isOidcFlow && !$isLoginPageAsset && !$this->isBypassRequested()) {
            // Correct URL to start the OIDC login flow with the provider parameter
            $oidcUrl = SettingsPiwik::getPiwikUrl() . '?module=RebelOIDC&action=signIn&provider=oidc';

            // Prevent redirect loops
            if (Url::getCurrentUrl() !== $oidcUrl) {
                header("Location: $oidcUrl");
                exit;
            }
        }
    }

    /**
     * Matomo submits the login form to "?module=Login", which drops the bypass parameter. Put it back
     * in the form's URL, so that every step of a bypassed login carries "normal" in the query string
     * and web server rules restricting that parameter also cover the password submission.
     */
    public function keepBypassOnLoginForm(&$result, $module)
    {
        if ($module !== Piwik::getLoginPluginName() || !is_string($result) || !$this->isBypassRequested()) {
            return;
        }

        $result = preg_replace(
            '/(<form\b[^>]*\baction="\?module=' . preg_quote($module, '/') . ')(?=")/',
            '$1&amp;normal=1',
            $result
        ) ?? $result;
    }

    /**
     * Only the query string counts: accepting "normal" from a POST body would let requests avoid
     * web server rules that restrict the parameter.
     */
    private function isBypassRequested(): bool
    {
        return !empty($_GET['normal'])
            && StaticContainer::get(SystemSettings::class)->allowNormalLogin->getValue();
    }
}
