<?php

/**
 * Contao Open Source CMS
 *
 * simple extension to provide a share buttons module
 *
 * @copyright inspiredminds 2014-2019
 * @package   sharebuttons
 * @link      http://www.inspiredminds.at
 * @author    Fritz Michael Gschwantner <fmg@inspiredminds.at>
 * @license   LGPL-3.0-or-later
 */

namespace InspiredMinds\ContaoShareButtonsBundle\Controller\ContentElement;

use Contao\ContentModel;
use Contao\CoreBundle\Controller\ContentElement\AbstractContentElementController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsContentElement;
use Contao\CoreBundle\Twig\FragmentTemplate;
use Contao\Template;
use InspiredMinds\ContaoShareButtonsBundle\ShareButtons;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsContentElement(type: 'ContentShareButtons', category: 'links', template: 'ce_sharebuttons')]
class ShareButtonsController extends AbstractContentElementController
{
    protected function getResponse(FragmentTemplate|Template $template, ContentModel $model, Request $request): Response
    {
        // show share buttons in backend
        if (ShareButtons::isBackendRequest()) {
            $template->sharebuttons = ShareButtons::createShareButtons($model->sharebuttons_networks,
                $model->sharebuttons_theme,
                $model->sharebuttons_template,
                null,
                null,
                null,
                null,
                $model->pid
            );
            // otherwise generate insert tag
        } else {
            $template->sharebuttons = ShareButtons::createInsertTag(
                $model->sharebuttons_networks,
                $model->sharebuttons_theme,
                $model->sharebuttons_template,
                $model->pid
            );
        }

        return $template->getResponse();
    }
}
