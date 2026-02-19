<?php

declare(strict_types=1);

/**
 * Contao Open Source CMS.
 *
 * simple extension to provide a share buttons module
 *
 * @copyright inspiredminds 2015-2019
 * @see      http://www.inspiredminds.at
 * @license   LGPL-3.0-or-later
 */

/*
 * Front end modules
 */

use InspiredMinds\ContaoShareButtonsBundle\ShareButtons;

$GLOBALS['FE_MOD']['miscellaneous']['sharebuttons'] = 'ModuleShareButtons';

/*
 * Content elements
 */
$GLOBALS['TL_CTE']['links']['sharebuttons'] = 'ContentShareButtons';

/*
 * Hooks
 */
$GLOBALS['TL_HOOKS']['parseArticles'][] = ['ShareButtons', 'parseArticles'];
$GLOBALS['TL_HOOKS']['replaceInsertTags'][] = ['ShareButtons', 'replaceInsertTag'];
$GLOBALS['TL_HOOKS']['parseTemplate'][] = ['ShareButtons', 'parseTemplate'];
$GLOBALS['TL_HOOKS']['isVisibleElement'][] = ['ShareButtons', 'isVisibleElement'];

/*
 * CSS
 */
if (ShareButtons::isBackendRequest()) {
    $GLOBALS['TL_CSS'][] = 'bundles/sharebuttons/assets/backend.css';
}

/*
 * Custom settings
 */
$GLOBALS['sharebuttons']['networks'] = [
    'facebook' => 'Facebook',
    'twitter' => 'Twitter',
    'linkedin' => 'LinkedIn',
    'xing' => 'Xing',
    'mail' => 'E-Mail',
    'tumblr' => 'tumblr',
    'pinterest' => 'Pinterest',
    'reddit' => 'Reddit',
    'whatsapp' => 'WhatsApp',
    'print' => 'Print',
    'pdf' => 'PDF',
];

$GLOBALS['sharebuttons']['themes'] = [
    'text' => ['Text', ''],
    'boxxed' => ['Boxxed', 'bundles/sharebuttons/assets/boxxed/boxxed.css'],
    'boxxed_16' => ['Boxxed (16px)', 'bundles/sharebuttons/assets/boxxed/boxxed_16.css'],
    'contao' => ['Contao', 'bundles/sharebuttons/assets/contao.css'],
    'light' => ['Light', 'bundles/sharebuttons/assets/light/light.css'],
    'shadow' => ['Shadow', 'bundles/sharebuttons/assets/shadow/shadow.css'],
    'simpleflat' => ['Simple Flat', 'bundles/sharebuttons/assets/simpleflat/simpleflat.css'],
    'simpleicons_black' => ['Simple Icons Black', 'bundles/sharebuttons/assets/simpleicons/simpleicons_black.css'],
    'simpleicons_white' => ['Simple Icons White', 'bundles/sharebuttons/assets/simpleicons/simpleicons_white.css'],
    'fontawesome' => ['Font Awesome', 'bundles/sharebuttons/assets/fontawesome.css'],
];
