{**
 * templates/settingsForm.tpl
 *
 * Copyright (c) 2026 Bugles (shaoyinzi654-source)
 * Distributed under the GNU GPL v3. For full terms see the file LICENSE.
 *
 * Settings form for the scrollProgress plugin.
 *}
<script>
	$(function() {ldelim}
		$('#scrollProgressSettingsForm').pkpHandler('$.pkp.controllers.form.AjaxFormHandler');
	{rdelim});
</script>

<form class="pkp_form" id="scrollProgressSettingsForm" method="post" action="{url router=PKP\core\PKPApplication::ROUTE_COMPONENT op="manage" category="generic" plugin=$pluginName verb="settings" save=true}">
	{csrf}
	{include file="controllers/notification/inPlaceNotification.tpl" notificationId="scrollProgressSettingsFormNotification"}

	<div id="description">{translate key="plugins.generic.scrollProgress.manager.settings.description"}</div>

	{fbvFormArea id="scrollProgressSettingsFormArea"}
		{fbvElement type="text" id="bar_color" value=$bar_color label="plugins.generic.scrollProgress.manager.settings.bar_color" size=$fbvStyles.size.MEDIUM}
		{fbvElement type="text" id="thickness" value=$thickness label="plugins.generic.scrollProgress.manager.settings.thickness" size=$fbvStyles.size.MEDIUM}
		{fbvElement type="checkbox" id="show_percentage" value=1 checked=$show_percentage label="plugins.generic.scrollProgress.manager.settings.show_percentage"}
	{/fbvFormArea}

	{fbvFormButtons}

	<p><span class="formRequired">{translate key="common.requiredField"}</span></p>
</form>
