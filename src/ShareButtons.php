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

namespace InspiredMinds\ContaoShareButtonsBundle;

use Contao\ArticleModel;
use Contao\CalendarModel;
use Contao\ContentModel;
use Contao\Controller;
use Contao\DataContainer;
use Contao\Environment;
use Contao\FrontendTemplate;
use Contao\Input;
use Contao\Model;
use Contao\Module;
use Contao\ModuleNews;
use Contao\NewsArchiveModel;
use Contao\StringUtil;
use Contao\System;
use Contao\Template;

class ShareButtons
{
    public const DEFAULT_THEME = '';

    public const DEFAULT_TEMPLATE = 'sharebuttons_default';

    public static function createShareButtons($networks, $theme = self::DEFAULT_THEME, $template = self::DEFAULT_TEMPLATE, $url = null, $title = null, $description = null, $image = null, $articleId = null)
    {
        // access to page
        global $objPage;

        if (!$objPage) {
            return '';
        }

        // try to deserialize
        if (\is_string($networks)) {
            $networks = StringUtil::deserialize($networks);
        }

        $networks = array_intersect($networks, array_keys($GLOBALS['sharebuttons']['networks']));

        // if there are no networks, don't do anything
        if (0 === \count($networks)) {
            return '';
        }

        // process theme
        if ('sharebuttons_none' === $theme || 'none' === $theme || !\in_array($theme, array_keys($GLOBALS['sharebuttons']['themes']), true)) {
            $theme = '';
        }

        // force theme to fontawesome if fontawesome template is used
        if (false !== stripos((string) $template, 'fontawesome') && '' !== $theme && 'text' !== $theme) {
            $theme = 'fontawesome';
        }
        // force template to fontawesome if fontawesome theme is used
        elseif ('fontawesome' === $theme) {
            $template = 'sharebuttons_fontawesome';
        }

        // check for empty template
        if (!$template) {
            $template = self::DEFAULT_TEMPLATE;
        }

        // create share buttons template
        $objButtonsTemplate = new FrontendTemplate($template);

        // assign enabled networks to template
        $objButtonsTemplate->networks = $networks;

        // determine the share image (e.g. for pinterest)
        if (!$image && isset($GLOBALS['SOCIAL_IMAGES']) && \is_array($GLOBALS['SOCIAL_IMAGES']) && \count($GLOBALS['SOCIAL_IMAGES']) > 0) {
            $image = Environment::get('base').$GLOBALS['SOCIAL_IMAGES'][0];
        }

        // process url
        if ($url && 0 !== stripos((string) $url, 'http')) {
            $url = Environment::get('base').$url;
        }

        // assign url, title, theme, image, description to template
        $objButtonsTemplate->url = rawurlencode((string) $url ?: Environment::get('base').Environment::get('request'));
        $objButtonsTemplate->title = rawurlencode(strip_tags($title ?: ((string) (string) $objPage->pageTitle ?: $objPage->title)));
        $objButtonsTemplate->theme = $theme;
        $objButtonsTemplate->image = rawurlencode((string) $image);
        $objButtonsTemplate->description = rawurlencode(strip_tags((string) $description ?: (string) $objPage->description));

        // add translations to template
        $translations = $GLOBALS['TL_LANG']['sharebuttons'];
        $translations['mail_subject'] = rawurlencode((string) $translations['mail_subject']);
        $objButtonsTemplate->lang = $translations;

        // add PDF link
        if (\in_array('pdf', $networks, true)) {
            $objArticle = $articleId ? ArticleModel::findById($articleId) : ArticleModel::findPublishedByPidAndColumn($objPage->id, 'main');

            if (null !== $objArticle) {
                $request = Environment::get('indexFreeRequest');
                $objButtonsTemplate->pdfLink = $request.(str_contains((string) $request, '?') ? '&amp;' : '?').'pdf='.$objArticle->id;
            }
        }

        // insert CSS if necessary
        if ($theme) {
            $GLOBALS['TL_CSS'][] = 'system/modules/sharebuttons/assets/base.css||static';
            $css_theme = $GLOBALS['sharebuttons']['themes'][$theme][1];

            if (\defined('TL_ROOT')) {
                $projectDir = \constant('TL_ROOT');
            }
            else {
                $projectDir = System::getContainer()->getParameter('kernel.project_dir');
            }

            if (is_file($projectDir.'/'.$css_theme)) {
                $GLOBALS['TL_CSS'][] = $css_theme.'||static';
            }
        }

        // insert javascript
        $GLOBALS['TL_JAVASCRIPT'][] = 'system/modules/sharebuttons/assets/scripts.js|async';

        // return parsed template
        return $objButtonsTemplate->parse();
    }

    public static function createInsertTag($networks, $theme = '', $template = '', $articleId = null): string
    {
        // try to deserialize
        if (\is_string($networks)) {
            $networks = StringUtil::deserialize($networks, true);
        }

        $networks = array_intersect($networks, array_keys($GLOBALS['sharebuttons']['networks']));

        // check for networks
        if (0 === \count($networks)) {
            return '';
        }

        $elements = [];

        if ($theme) {
            $elements[] = $theme;
        }

        if ($template) {
            $elements[] = $template;
        }

        $elements[] = implode(':', $networks);

        if ($articleId) {
            $elements[] = $articleId;
        }

        // build insert tag
        return '{{sharebuttons::'.implode('::', $elements).'}}';
    }

    /**
     * parseArticles hook for news.
     */
    public function parseArticles(Template $objTemplate, array $arrData, Module $objModule): void
    {
        // check for news module
        if (!$objModule instanceof ModuleNews) {
            return;
        }

        // get the news archive
        $objArchive = NewsArchiveModel::findById($arrData['pid']);

        // get the networks for the archive
        $arrNetworks = StringUtil::deserialize($objArchive->sharebuttons_networks, true);

        // prepare sharebuttons string
        $strSharebuttons = '';

        // check if there are any networks
        if (\count($arrNetworks) > 0) {
            // set data
            $theme = $objArchive->sharebuttons_theme;
            $template = $objArchive->sharebuttons_template;
            $url = $objTemplate->link;
            $title = $arrData['headline'];
            $description = $arrData['teaser'];
            $image = $objTemplate->addImage && $objTemplate->singleSRC ? Environment::get('base').$objTemplate->singleSRC : null;

            // create the share buttons
            $strSharebuttons = self::createShareButtons($arrNetworks, $theme, $template, $url, $title, $description, $image);
        }

        // set sharebuttons string
        $objTemplate->sharebuttons = $strSharebuttons;
    }

    /**
     * parseTemplate hook for articles and events.
     */
    public function parseTemplate(Template $objTemplate): void
    {
        // check for mod_article template
        if (false !== stripos($objTemplate->getName(), 'mod_article')) {
            // prepare sharebuttons string
            $strSharebuttons = '';

            // get the networks
            $arrNetworks = StringUtil::deserialize($objTemplate->sharebuttons_networks);

            // check if there are any networks
            if ($arrNetworks) {
                // set data
                $networks = $arrNetworks;
                $theme = $objTemplate->sharebuttons_theme;
                $template = $objTemplate->sharebuttons_template;
                $url = $objTemplate->href;
                $title = $objTemplate->title;
                $description = $objTemplate->teaser;

                // create the share buttons
                $strSharebuttons = self::createShareButtons($networks, $theme, $template, $url, $title, $description, null, $objTemplate->id);
            }

            // set sharebuttons variable
            $objTemplate->sharebuttons = $strSharebuttons;
        } // check for event template
        elseif (0 === stripos($objTemplate->getName(), 'event_')) {
            // prepare sharebuttons string
            $strSharebuttons = '';

            // get the calendar
            if (($objCalendar = CalendarModel::findById($objTemplate->pid)) !== null) {
                // get the networks
                $arrNetworks = StringUtil::deserialize($objCalendar->sharebuttons_networks);

                // check if there are any networks
                if ($arrNetworks) {
                    // set data
                    $networks = $arrNetworks;
                    $theme = $objCalendar->sharebuttons_theme;
                    $template = $objCalendar->sharebuttons_template;
                    $url = $objTemplate->href;
                    $title = $objTemplate->title;
                    $description = $objTemplate->teaser;
                    $image = $objTemplate->singleSRC;

                    // create the share buttons
                    $strSharebuttons = self::createShareButtons($networks, $theme, $template, $url, $title, $description, $image);
                }
            }

            // set sharebuttons variable
            $objTemplate->sharebuttons = $strSharebuttons;
        }
    }

    /**
     * replaceInsertTag hook.
     *
     * @param string $strTag
     * @param bool   $blnCache
     *
     * @return string
     */
    public function replaceInsertTag($strTag, $blnCache = false)
    {
        // split tag
        $arrTag = explode('::', $strTag);

        // check for share button tag
        if ('sharebuttons' !== $arrTag[0]) {
            return false;
        }

        array_shift($arrTag);

        // determine theme, networks and template
        $networks = [];
        $theme = self::DEFAULT_THEME;
        $template = self::DEFAULT_TEMPLATE;
        $articleId = null;

        // go through each parameter
        while (\count($arrTag) > 0) {
            // get the parameter
            $strParam = array_shift($arrTag);

            // check for theme
            if (\in_array($strParam, array_keys($GLOBALS['sharebuttons']['themes']), true)) {
                $theme = $strParam;
                continue;
            }

            // check for template
            if (str_contains($strParam, 'sharebuttons_')) {
                $template = $strParam;
                continue;
            }

            // check for article id
            if (is_numeric($strParam)) {
                $articleId = (int) $strParam;
            }

            // check for networks
            if (0 === \count($networks)) {
                $networks = array_intersect(explode(':', $strParam), array_keys($GLOBALS['sharebuttons']['networks']));
            }
        }

        // create sharebuttons
        return self::createShareButtons($networks, $theme, $template, null, null, null, null, $articleId);
    }

    /**
     * This dynamically allows PDF printing by checking whether a "pdf" share
     * network is enabled for the article itself or one of its content elements.
     */
    public function isVisibleElement(Model $objElement, bool $blnReturn): bool
    {
        if (!$objElement instanceof ArticleModel) {
            return $blnReturn;
        }

        $articleId = Input::get('pdf');

        if (null === $articleId || (int) $objElement->id !== (int) $articleId) {
            return $blnReturn;
        }

        $printable = $objElement->printable;

        if (1 === (int) $printable) {
            return $blnReturn;
        }

        $options = StringUtil::deserialize($printable, true);

        if (\in_array('pdf', $options, true)) {
            return $blnReturn;
        }

        $articleNetworks = StringUtil::deserialize($objElement->sharebuttons_networks, true);

        if (\in_array('pdf', $articleNetworks, true)) {
            $options[] = 'pdf';
            $objElement->printable = serialize($options);

            return $blnReturn;
        }

        $elements = ContentModel::findPublishedByPidAndTable((int) $objElement->id, $objElement->getTable());

        if (null === $elements) {
            return $blnReturn;
        }

        foreach ($elements as $element) {
            if ('sharebuttons' !== $element->type) {
                continue;
            }

            $elementNetworks = StringUtil::deserialize($element->sharebuttons_networks, true);

            if (\in_array('pdf', $elementNetworks, true)) {
                $options[] = 'pdf';
                $objElement->printable = serialize($options);

                return $blnReturn;
            }
        }

        return $blnReturn;
    }

    /**
     * DCA functions.
     */
    public function getNetworks(DataContainer $dc)
    {
        $networks = $GLOBALS['sharebuttons']['networks'];

        // Only allow PDF button in article settings and as a content element
        if (!\in_array($dc->table, ['tl_article', 'tl_content'], true)) {
            unset($networks['pdf']);
        }

        foreach ($networks as $network => &$label) {
            if (!empty($GLOBALS['TL_LANG']['sharebuttons']['networks'][$network])) {
                $label = $GLOBALS['TL_LANG']['sharebuttons']['networks'][$network];
            }
        }

        return $networks;
    }

    /**
     * @return mixed[]
     */
    public function getButtonThemes(): array
    {
        $themes = [
            '' => $GLOBALS['TL_LANG']['sharebuttons']['no_theme'],
        ];

        foreach ($GLOBALS['sharebuttons']['themes'] as $k => $v) {
            $themes[$k] = $v[0];
        }

        return $themes;
    }

    public function getSharebuttonsTemplates()
    {
        return Controller::getTemplateGroup('sharebuttons_');
    }

    public static function isBackendRequest(): bool
    {
        if (method_exists(System::class, 'getContainer')) {
            $container = System::getContainer();
            $request = $container->get('request_stack')->getCurrentRequest();

            return $request && $container->get('contao.routing.scope_matcher')->isBackendRequest($request);
        }

        if (\defined('TL_MODE')) {
            return 'BE' === \constant('TL_MODE');
        }

        return false;
    }
}
