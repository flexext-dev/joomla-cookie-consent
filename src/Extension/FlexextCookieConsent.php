<?php
/**
 * @package     FlexExt.CookieConsent
 * @copyright   (C) 2026 FlexExt. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

declare(strict_types=1);

namespace FlexExt\Plugin\System\FlexextCookieConsent\Extension;

\defined('_JEXEC') or die;

use Joomla\CMS\Document\HtmlDocument;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\CMS\Uri\Uri;
use Joomla\Event\SubscriberInterface;

final class FlexextCookieConsent extends CMSPlugin implements SubscriberInterface
{
    /**
     * Load plugin language files automatically.
     *
     * @var bool
     */
    protected $autoloadLanguage = true;

    public static function getSubscribedEvents(): array
    {
        return [
            'onBeforeCompileHead' => 'onBeforeCompileHead',
            'onAfterRender'       => 'onAfterRender',
        ];
    }

    private function shouldRun(): bool
    {
        $app = $this->getApplication();
        if (!$app || !$app->isClient('site')) {
            return false;
        }

        // Yield gracefully if the full PRO plugin is already enabled on the same site.
        if (PluginHelper::isEnabled('system', 'flexext_consent')) {
            return false;
        }

        $doc = $app->getDocument();
        if (!($doc instanceof HtmlDocument)) {
            return false;
        }

        $format = strtolower((string) $app->getInput()->getCmd('format', 'html'));
        if ($format !== '' && $format !== 'html') {
            return false;
        }

        return true;
    }

    public function onBeforeCompileHead(): void
    {
        if (!$this->shouldRun()) {
            return;
        }

        $app = $this->getApplication();
        $doc = $app->getDocument();
        if (!($doc instanceof HtmlDocument)) {
            return;
        }

        $wa = $doc->getWebAssetManager();
        $wa->registerAndUseStyle(
            'plg_system_flexext_cookieconsent.css',
            'media/plg_system_flexext_cookieconsent/css/consent.css',
            ['version' => '1.0.0']
        );
        $wa->registerAndUseScript(
            'plg_system_flexext_cookieconsent.js',
            'media/plg_system_flexext_cookieconsent/js/consent.js',
            ['version' => '1.0.0'],
            ['defer' => true]
        );

        $enableGcm = (int) $this->params->get('enable_gcm', 1) === 1;
        $cookieDays = max(1, min(365, (int) $this->params->get('cookie_days', 180)));

        $cfg = [
            'gcm'        => $enableGcm,
            'cookieDays' => $cookieDays,
            'cookieName' => 'flx_cc_consent',
        ];

        $inline = 'window.FLX_CC_CONFIG=' . json_encode($cfg, JSON_UNESCAPED_SLASHES) . ';';
        if ($enableGcm) {
            $inline .= 'window.dataLayer=window.dataLayer||[];'
                . 'function gtag(){window.dataLayer.push(arguments);}'
                . "gtag('consent','default',{"
                . "'ad_storage':'denied',"
                . "'ad_user_data':'denied',"
                . "'ad_personalization':'denied',"
                . "'analytics_storage':'denied',"
                . "'functionality_storage':'granted',"
                . "'security_storage':'granted',"
                . "'wait_for_update':500"
                . '});';
        }

        $wa->addInlineScript($inline, ['position' => 'before'], [], ['plg_system_flexext_cookieconsent.js']);
    }

    public function onAfterRender(): void
    {
        if (!$this->shouldRun()) {
            return;
        }

        $app  = $this->getApplication();
        $body = (string) $app->getBody();
        if ($body === '' || stripos($body, '</body>') === false || strpos($body, 'id="flx-cc-root"') !== false) {
            return;
        }

        $this->loadLanguage();

        $layout      = $this->params->get('banner_layout', 'bar') === 'card' ? 'card' : 'bar';
        $themeMode   = (string) $this->params->get('theme_mode', 'auto');
        if (!in_array($themeMode, ['auto', 'light', 'dark'], true)) {
            $themeMode = 'auto';
        }
        $showReopen  = (int) $this->params->get('show_reopen_badge', 1) === 1;
        $privacyUrl  = trim((string) $this->params->get('privacy_url', '/privacy-policy'));
        if ($privacyUrl !== '' && !preg_match('#^(https?://|/)#i', $privacyUrl)) {
            $privacyUrl = rtrim(Uri::root(true), '/') . '/' . ltrim($privacyUrl, '/');
        }

        $title   = trim((string) $this->params->get('banner_title', ''));
        $message = trim((string) $this->params->get('banner_message', ''));
        if ($title === '') {
            $title = Text::_('PLG_SYSTEM_FLEXEXT_COOKIECONSENT_DEFAULT_TITLE');
        }
        if ($message === '') {
            $message = Text::_('PLG_SYSTEM_FLEXEXT_COOKIECONSENT_DEFAULT_MESSAGE');
        }

        $e = static fn (string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');

        $privacyLinkHtml = '';
        if ($privacyUrl !== '') {
            $privacyLinkHtml = ' <a class="flx-cc-link" href="' . $e($privacyUrl) . '">'
                . $e(Text::_('PLG_SYSTEM_FLEXEXT_COOKIECONSENT_PRIVACY_LINK')) . '</a>';
        }

        $reopenHtml = '';
        if ($showReopen) {
            $reopenHtml = '<button type="button" id="flx-cc-reopen" class="flx-cc-reopen" hidden aria-label="'
                . $e(Text::_('PLG_SYSTEM_FLEXEXT_COOKIECONSENT_REOPEN_LABEL')) . '">'
                . '<span aria-hidden="true">&#128737;</span> '
                . '<span>' . $e(Text::_('PLG_SYSTEM_FLEXEXT_COOKIECONSENT_REOPEN_LABEL')) . '</span>'
                . '</button>';
        }

        $html = "\n" . '<div id="flx-cc-root" class="flx-cc-root flx-cc-theme-' . $e($themeMode) . '" data-layout="' . $e($layout) . '">'
            . '<section id="flx-cc-banner" class="flx-cc-banner flx-cc-layout-' . $e($layout) . '" role="dialog" aria-modal="false" aria-labelledby="flx-cc-title" hidden>'
            . '<div class="flx-cc-inner">'
            . '<div class="flx-cc-copy">'
            . '<h2 id="flx-cc-title" class="flx-cc-title">' . $e($title) . '</h2>'
            . '<p class="flx-cc-desc">' . $e($message) . $privacyLinkHtml . '</p>'
            . '</div>'
            . '<div class="flx-cc-actions">'
            . '<button type="button" class="flx-cc-btn flx-cc-btn-secondary" data-flx-cc-action="reject">' . $e(Text::_('PLG_SYSTEM_FLEXEXT_COOKIECONSENT_BTN_REJECT')) . '</button>'
            . '<button type="button" class="flx-cc-btn flx-cc-btn-ghost" data-flx-cc-action="prefs">' . $e(Text::_('PLG_SYSTEM_FLEXEXT_COOKIECONSENT_BTN_PREFS')) . '</button>'
            . '<button type="button" class="flx-cc-btn flx-cc-btn-primary" data-flx-cc-action="accept">' . $e(Text::_('PLG_SYSTEM_FLEXEXT_COOKIECONSENT_BTN_ACCEPT')) . '</button>'
            . '</div>'
            . '</div>'
            . '</section>'
            . '<div id="flx-cc-modal" class="flx-cc-backdrop" role="dialog" aria-modal="true" aria-labelledby="flx-cc-modal-title" hidden>'
            . '<div class="flx-cc-modal">'
            . '<div class="flx-cc-modal-head">'
            . '<h2 id="flx-cc-modal-title" class="flx-cc-title">' . $e(Text::_('PLG_SYSTEM_FLEXEXT_COOKIECONSENT_MODAL_TITLE')) . '</h2>'
            . '<button type="button" class="flx-cc-close" data-flx-cc-action="close" aria-label="' . $e(Text::_('PLG_SYSTEM_FLEXEXT_COOKIECONSENT_BTN_CLOSE')) . '">&times;</button>'
            . '</div>'
            . '<div class="flx-cc-modal-body">'
            . '<div class="flx-cc-row">'
            . '<div class="flx-cc-row-text"><strong>' . $e(Text::_('PLG_SYSTEM_FLEXEXT_COOKIECONSENT_CAT_NECESSARY')) . '</strong><span>' . $e(Text::_('PLG_SYSTEM_FLEXEXT_COOKIECONSENT_CAT_NECESSARY_DESC')) . '</span></div>'
            . '<span class="flx-cc-always">' . $e(Text::_('PLG_SYSTEM_FLEXEXT_COOKIECONSENT_ALWAYS_ACTIVE')) . '</span>'
            . '</div>'
            . '<label class="flx-cc-row" for="flx-cc-opt-analytics">'
            . '<div class="flx-cc-row-text"><strong>' . $e(Text::_('PLG_SYSTEM_FLEXEXT_COOKIECONSENT_CAT_ANALYTICS')) . '</strong><span>' . $e(Text::_('PLG_SYSTEM_FLEXEXT_COOKIECONSENT_CAT_ANALYTICS_DESC')) . '</span></div>'
            . '<input type="checkbox" id="flx-cc-opt-analytics" class="flx-cc-check" />'
            . '</label>'
            . '<label class="flx-cc-row" for="flx-cc-opt-marketing">'
            . '<div class="flx-cc-row-text"><strong>' . $e(Text::_('PLG_SYSTEM_FLEXEXT_COOKIECONSENT_CAT_MARKETING')) . '</strong><span>' . $e(Text::_('PLG_SYSTEM_FLEXEXT_COOKIECONSENT_CAT_MARKETING_DESC')) . '</span></div>'
            . '<input type="checkbox" id="flx-cc-opt-marketing" class="flx-cc-check" />'
            . '</label>'
            . '</div>'
            . '<div class="flx-cc-modal-foot">'
            . '<button type="button" class="flx-cc-btn flx-cc-btn-secondary" data-flx-cc-action="reject">' . $e(Text::_('PLG_SYSTEM_FLEXEXT_COOKIECONSENT_BTN_REJECT')) . '</button>'
            . '<button type="button" class="flx-cc-btn flx-cc-btn-primary" data-flx-cc-action="save">' . $e(Text::_('PLG_SYSTEM_FLEXEXT_COOKIECONSENT_BTN_SAVE')) . '</button>'
            . '</div>'
            . '</div>'
            . '</div>'
            . $reopenHtml
            . '</div>' . "\n";

        $pos = strripos($body, '</body>');
        if ($pos !== false) {
            $body = substr($body, 0, $pos) . $html . substr($body, $pos);
            $app->setBody($body);
        }
    }
}
