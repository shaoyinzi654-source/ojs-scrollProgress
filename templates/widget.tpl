{**
 * templates/widget.tpl
 *
 * Copyright (c) 2026 Bugles (shaoyinzi654-source)
 * Distributed under the GNU GPL v3. For full terms see the file LICENSE.
 *
 * Generic injection point for the scrollProgress plugin frontend assets.
 *}
{$pMarkup}
{if $pCssUrl}<link rel="stylesheet" href="{$pCssUrl|escape}">{/if}
<script>window.{$pCfgName} = {$pConfig};</script>
<script src="{$pJsUrl|escape}" defer></script>
