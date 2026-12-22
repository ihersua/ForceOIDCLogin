<?php
namespace Piwik\Plugins\ForceOIDCLogin;

use Piwik\Piwik;
use Piwik\Settings\FieldConfig;
use Piwik\Settings\Setting;

class SystemSettings extends \Piwik\Settings\Plugin\SystemSettings
{
    /** @var Setting */
    public $allowNormalLogin;

    protected function init()
    {
        $this->allowNormalLogin = $this->makeSetting('allowNormalLogin', true, FieldConfig::TYPE_BOOL, function (FieldConfig $field) {
            $field->title = Piwik::translate('ForceOIDCLogin_AllowNormalLogin');
            $field->description = Piwik::translate('ForceOIDCLogin_AllowNormalLoginDescription');
            $field->inlineHelp = Piwik::translate('ForceOIDCLogin_AllowNormalLoginHelp');
            $field->uiControl = FieldConfig::UI_CONTROL_CHECKBOX;
        });
    }
}
