<?php
/**
 * @package     FlexExt.CookieConsent
 * @copyright   (C) 2026 FlexExt. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use FlexExt\Plugin\System\FlexextCookieConsent\Extension\FlexextCookieConsent;

if (!class_exists(FlexextCookieConsent::class, false)) {
    require_once dirname(__DIR__) . '/src/Extension/FlexextCookieConsent.php';
}

return new class () implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->set(
            PluginInterface::class,
            function (Container $container) {
                $plugin = new FlexextCookieConsent(
                    (array) PluginHelper::getPlugin('system', 'flexext_cookieconsent')
                );
                $plugin->setApplication(Factory::getApplication());

                return $plugin;
            }
        );
    }
};
