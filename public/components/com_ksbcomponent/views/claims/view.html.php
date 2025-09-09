<?php
/**
 * @package    KsbComponent
 *
 * @author     grant <your@email.com>
 * @copyright  A copyright
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @link       http://your.url.com
 */

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\HtmlView;

defined('_JEXEC') or die;

class KsbComponentViewClaims extends HtmlView {

    function display($tpl = null) {
        $ppSiteUrl = Factory::getApplication()->input->get('embedurl', null, 'STRING');
        
        // Define valid embedurl values from the switch statement
        $validEmbedUrls = [
            "http://127.0.0.1",
            "http://pricing.localhost:8080",
            "http://localhost:8080",
            "https://pricing-devel.ksbusa.com",
            "https://pricing.ksbusa.com"
        ];

        if ($ppSiteUrl) {
            // If embedurl is provided, validate it's one of the allowed values
            if (!in_array($ppSiteUrl, $validEmbedUrls)) {
                throw new InvalidArgumentException("Invalid embedurl value");
            }
        } else {
            // Fallback logic when embedurl is not provided
            $ppSiteUrl = "https://pricing-devel.ksbusa.com";
            switch (JURI::base()) {
                case "http://localhost/":
                    $ppSiteUrl = "http://127.0.0.1";
                    break;
                case "http://localhost:3000/":
                    $ppSiteUrl = "http://127.0.0.1";
                    break;
                case "https://customer-suite-dev.ksbusa.com/":
                    $ppSiteUrl = "https://pricing-devel.ksbusa.com";
                    break;
                case "https://ksbresourcecenter-dev.com/":
                    $ppSiteUrl = "https://pricing-devel.ksbusa.com";
                    break;
                case "https://ksbresourcecenter.com/":
                    $ppSiteUrl = "https://pricing.ksbusa.com";
                    break;
                case "https://myksbx.ksb.com/":
                    $ppSiteUrl = "https://pricing.ksbusa.com";
                    break;
            }
        }

        $pageType = Factory::getApplication()->input->get('page', 'form', 'STRING');
        $this->pageType = $pageType;
        $this->ppSiteUrl = $ppSiteUrl;
        $this->iframeUrl = [
            "admin" => "$ppSiteUrl/claims.php",
            "form" => "$ppSiteUrl/claim.php",
            "ksbx-form" => "$ppSiteUrl/ksbxclaim.php",
            "ksbx-admin" => "$ppSiteUrl/ksbxclaims.php",
        ][$pageType];
        return parent::display($tpl);
    }
}
