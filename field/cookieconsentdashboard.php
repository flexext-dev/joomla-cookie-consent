<?php
/**
 * @package     FlexExt.CookieConsent
 * @copyright   (C) 2026 FlexExt. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Form\FormField;
use Joomla\CMS\Language\Text;

class JFormFieldCookieconsentdashboard extends FormField
{
    protected $type = 'Cookieconsentdashboard';

    protected function getInput(): string
    {
        $e = static fn (string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
        $proUrl = 'https://flexext.dev/en-gb/product/joomla-consent-shield-gdpr-pro';

        return '<style>'
            . '.flx-cc-adm{--fc-bg:#ffffff;--fc-surface:#f8fafc;--fc-fg:#0f172a;--fc-muted:#334155;--fc-border:#cbd5e1;--fc-accent:#0369a1;--fc-accent-fg:#ffffff;--fc-ok-bg:#dcfce7;--fc-ok-fg:#14532d;--fc-code-bg:#0f172a;--fc-code-fg:#f8fafc;color:var(--fc-fg);max-width:960px;font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;}'
            . '[data-bs-theme="dark"] .flx-cc-adm,[data-color-scheme="dark"] .flx-cc-adm{--fc-bg:#111827;--fc-surface:#1e293b;--fc-fg:#f8fafc;--fc-muted:#cbd5e1;--fc-border:#334155;--fc-accent:#38bdf8;--fc-accent-fg:#082f49;--fc-ok-bg:#052e16;--fc-ok-fg:#86efac;--fc-code-bg:#020617;--fc-code-fg:#e2e8f0;}'
            . '.flx-cc-adm-card{background:var(--fc-bg);border:1px solid var(--fc-border);border-radius:12px;padding:20px;margin-bottom:16px;}'
            . '.flx-cc-adm-card h3{margin:0 0 8px 0;font-size:18px;color:var(--fc-fg);}'
            . '.flx-cc-adm-card p{margin:0 0 12px 0;font-size:14px;line-height:1.55;color:var(--fc-muted);}'
            . '.flx-cc-adm-pills{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px;}'
            . '.flx-cc-adm-pill{display:inline-block;padding:4px 10px;border-radius:999px;font-size:12px;font-weight:700;background:var(--fc-ok-bg);color:var(--fc-ok-fg);}'
            . '.flx-cc-adm-pre{background:var(--fc-code-bg);color:var(--fc-code-fg);padding:12px 14px;border-radius:8px;font-family:ui-monospace,Consolas,monospace;font-size:12px;overflow-x:auto;margin:8px 0 0 0;}'
            . '.flx-cc-adm-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:14px;}'
            . '.flx-cc-adm-box{background:var(--fc-surface);border:1px solid var(--fc-border);border-radius:10px;padding:14px;}'
            . '.flx-cc-adm-box h4{margin:0 0 8px 0;font-size:15px;color:var(--fc-fg);}'
            . '.flx-cc-adm-box ul{margin:0;padding-left:18px;font-size:13px;line-height:1.6;color:var(--fc-muted);}'
            . '.flx-cc-adm-cta{display:inline-block;margin-top:12px;padding:9px 16px;border-radius:8px;font-weight:700;font-size:13px;text-decoration:none;background:var(--fc-accent);color:var(--fc-accent-fg);}'
            . '</style>'
            . '<div class="flx-cc-adm">'
            . '<div class="flx-cc-adm-card">'
            . '<h3>' . $e(Text::_('PLG_SYSTEM_FLEXEXT_COOKIECONSENT_DASH_TITLE')) . '</h3>'
            . '<p>' . $e(Text::_('PLG_SYSTEM_FLEXEXT_COOKIECONSENT_DASH_SUBTITLE')) . '</p>'
            . '<div class="flx-cc-adm-pills">'
            . '<span class="flx-cc-adm-pill">Joomla 4 / 5 / 6 Native PSR-4</span>'
            . '<span class="flx-cc-adm-pill">Google Consent Mode Ready</span>'
            . '<span class="flx-cc-adm-pill">WCAG AA Light &amp; Dark</span>'
            . '<span class="flx-cc-adm-pill">Zero jQuery &bull; Zero DB Tables</span>'
            . '</div>'
            . '<p><strong>' . $e(Text::_('PLG_SYSTEM_FLEXEXT_COOKIECONSENT_GATE_HEADING')) . '</strong></p>'
            . '<pre class="flx-cc-adm-pre">&lt;script type="text/plain" data-flx-consent="analytics"&gt;
  /* Runs automatically after visitor enables Analytics cookies */
&lt;/script&gt;</pre>'
            . '</div>'
            . '<div class="flx-cc-adm-card">'
            . '<div class="flx-cc-adm-grid">'
            . '<div class="flx-cc-adm-box">'
            . '<h4>' . $e(Text::_('PLG_SYSTEM_FLEXEXT_COOKIECONSENT_INCLUDED_TITLE')) . '</h4>'
            . '<ul>'
            . '<li>GDPR &amp; ePrivacy cookie banner (Bottom Bar or Floating Card)</li>'
            . '<li>Pre-opt-in Google Consent Mode default &amp; live update signals</li>'
            . '<li>Necessary, Analytics &amp; Marketing preference toggles</li>'
            . '<li>Smart script gate (<code>data-flx-consent</code>) + <code>flexext:consent</code> DOM event</li>'
            . '<li>Persistent floating Privacy Settings reopen button</li>'
            . '</ul>'
            . '</div>'
            . '<div class="flx-cc-adm-box">'
            . '<h4>' . $e(Text::_('PLG_SYSTEM_FLEXEXT_COOKIECONSENT_PRO_TITLE')) . '</h4>'
            . '<ul>'
            . '<li>AES-256 Proof-of-Consent Audit Ledger in DB with SHA-256 IP hash &amp; CSV export</li>'
            . '<li>Automatic third-party script &amp; YouTube/Maps iframe blocker</li>'
            . '<li>Built-in 5-language banner switcher (EN, DE, PL, FR, ES)</li>'
            . '<li>Joomla Article selector for Privacy Policy + custom branding</li>'
            . '</ul>'
            . '<a class="flx-cc-adm-cta" href="' . $e($proUrl) . '" target="_blank" rel="noopener">'
            . $e(Text::_('PLG_SYSTEM_FLEXEXT_COOKIECONSENT_PRO_CTA')) . ' &rarr;</a>'
            . '</div>'
            . '</div>'
            . '</div>'
            . '</div>';
    }
}
