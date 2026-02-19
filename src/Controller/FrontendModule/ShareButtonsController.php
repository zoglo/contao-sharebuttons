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

namespace InspiredMinds\ContaoShareButtonsBundle\Controller\FrontendModule;

use Contao\CoreBundle\Controller\FrontendModule\AbstractFrontendModuleController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsFrontendModule;
use Contao\CoreBundle\Twig\FragmentTemplate;
use Contao\ModuleModel;
use Contao\Template;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsFrontendModule(type: 'ModuleShareButtons', category: 'miscellaneous', template: 'mod_sharebuttons')]
class ShareButtonsController extends AbstractFrontendModuleController
{
    protected function getResponse(FragmentTemplate|Template $template, ModuleModel $model, Request $request): Response
    {
        $template->sharebuttons = ShareButtons::createInsertTag(
            $model->sharebuttons_networks,
            $model->sharebuttons_theme,
            $model->sharebuttons_template
        );

        return $template->getResponse();
    }
}
