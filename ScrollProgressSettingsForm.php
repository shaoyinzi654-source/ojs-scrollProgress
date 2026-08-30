<?php
/**
 * @file plugins/generic/scrollProgress/ScrollProgressSettingsForm.php
 *
 * Copyright (c) 2026 Bugles (shaoyinzi654-source)
 * Distributed under the GNU GPL v3. For full terms see the file LICENSE.
 *
 * @class ScrollProgressSettingsForm
 *
 * @brief Settings form for the scrollProgress plugin.
 */

namespace APP\plugins\generic\scrollProgress;

use APP\template\TemplateManager;
use PKP\form\Form;

class ScrollProgressSettingsForm extends Form
{
    /** @var int */
    public $_contextId;

    /** @var object */
    public $_plugin;

    public function __construct($plugin, $contextId)
    {
        $this->_contextId = $contextId;
        $this->_plugin = $plugin;

        parent::__construct($plugin->getTemplateResource('settingsForm.tpl'));

		$this->addCheck(new \PKP\form\validation\FormValidatorCustom($this, 'thickness', 'optional', function ($v) { return is_numeric($v); }));
        $this->addCheck(new \PKP\form\validation\FormValidatorPost($this));
        $this->addCheck(new \PKP\form\validation\FormValidatorCSRF($this));
    }

    public function initData()
    {
        $this->_data = [
			'bar_color' => (string) $this->_plugin->getSetting($this->_contextId, 'bar_color'),
			'thickness' => (int) ($this->_plugin->getSetting($this->_contextId, 'thickness') ?: 4),
			'show_percentage' => (bool) $this->_plugin->getSetting($this->_contextId, 'show_percentage'),
        ];
        parent::initData();
    }

    public function readInputData()
    {
        $this->readUserVars([
			'bar_color',
			'thickness',
			'show_percentage',
        ]);
    }

    public function fetch($request, $template = null, $display = false)
    {
        $templateMgr = TemplateManager::getManager($request);
        $templateMgr->assign('pluginName', $this->_plugin->getName());
        return parent::fetch($request, $template, $display);
    }

    public function execute(...$functionArgs)
    {
			$this->_plugin->updateSetting($this->_contextId, 'bar_color', trim((string) $this->getData('bar_color')), 'string');
			$this->_plugin->updateSetting($this->_contextId, 'thickness', max(1, (int) $this->getData('thickness')), 'int');
			$this->_plugin->updateSetting($this->_contextId, 'show_percentage', (bool) $this->getData('show_percentage'), 'bool');
        parent::execute(...$functionArgs);
    }
}

if (!PKP_STRICT_MODE) {
    class_alias('\APP\plugins\generic\scrollProgress\ScrollProgressSettingsForm', '\ScrollProgressSettingsForm');
}
