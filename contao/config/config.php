<?php

/**
 * Contao Open Source CMS
 *
 * simple extension to provide a share buttons module
 *
 * @copyright inspiredminds 2015-2019
 * @package   sharebuttons
 * @link      http://www.inspiredminds.at
 * @author    Fritz Michael Gschwantner <fmg@inspiredminds.at>
 * @license   LGPL-3.0-or-later
 */


/**
 * Front end modules
 */

use InspiredMinds\ContaoShareButtonsBundle\ShareButtons;

$GLOBALS['FE_MOD']['miscellaneous']['sharebuttons'] = 'ModuleShareButtons';


/**
 * Content elements
 */
$GLOBALS['TL_CTE']['links']['sharebuttons'] = 'ContentShareButtons';


/**
 * Hooks
 */
$GLOBALS['TL_HOOKS']['parseArticles'][] = array('ShareButtons','parseArticles');
$GLOBALS['TL_HOOKS']['replaceInsertTags'][] = array('ShareButtons','replaceInsertTag');
$GLOBALS['TL_HOOKS']['parseTemplate'][] = array('ShareButtons','parseTemplate');
$GLOBALS['TL_HOOKS']['isVisibleElement'][] = array('ShareButtons','isVisibleElement');


/**
 * CSS
 */
if (ShareButtons::isBackendRequest()) {
	$GLOBALS['TL_CSS'][] = 'bundles/sharebuttons/assets/backend.css';
}

/**
 * Custom settings
 */
$GLOBALS['sharebuttons']['networks'] = array(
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
	'pdf' => 'PDF'
);

$GLOBALS['sharebuttons']['themes'] = array(
	'text'              => array('Text'              ,''),
	'boxxed'            => array('Boxxed'            ,'bundles/sharebuttons/assets/boxxed/boxxed.css'),
	'boxxed_16'         => array('Boxxed (16px)'     ,'bundles/sharebuttons/assets/boxxed/boxxed_16.css'),
	'contao'            => array('Contao'            ,'bundles/sharebuttons/assets/contao.css'),
	'light'             => array('Light'             ,'bundles/sharebuttons/assets/light/light.css'),
	'shadow'            => array('Shadow'            ,'bundles/sharebuttons/assets/shadow/shadow.css'),
	'simpleflat'        => array('Simple Flat'       ,'bundles/sharebuttons/assets/simpleflat/simpleflat.css'),
	'simpleicons_black' => array('Simple Icons Black','bundles/sharebuttons/assets/simpleicons/simpleicons_black.css'),
	'simpleicons_white' => array('Simple Icons White','bundles/sharebuttons/assets/simpleicons/simpleicons_white.css'),
	'fontawesome'       => array('Font Awesome'      ,'bundles/sharebuttons/assets/fontawesome.css')
);
