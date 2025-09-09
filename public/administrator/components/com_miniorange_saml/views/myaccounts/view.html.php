<?php


defined("\x5f\112\105\130\x45\103") or die;
use Joomla\CMS\MVC\View\HtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Language\Text;
class Miniorange_samlViewMyaccounts extends HtmlView
{
    protected $items;
    protected $pagination;
    protected $state;
    public function display($mN = null)
    {
        $this->state = $this->get("\x53\164\x61\164\x65");
        if (!count($errors = $this->get("\105\162\162\157\x72\x73"))) {
            goto BP;
        }
        throw new Exception(implode("\xa", $errors));
        BP:
        Miniorange_samlHelpersMiniorange_saml::addSubmenu("\155\171\141\x63\x63\x6f\165\156\x74\163");
        $this->addToolbar();
        parent::display($mN);
    }
    protected function addToolbar()
    {
        $Km = $this->get("\123\164\x61\x74\145");
        $p6 = Miniorange_samlHelpersMiniorange_saml::getActions();
        ToolbarHelper::title(Text::_("\x6d\x69\x6e\x69\x3c\163\160\141\x6e\x20\x73\164\x79\154\145\75\x22\143\x6f\154\x6f\162\x3a\157\x72\x61\156\x67\145\73\x6d\141\162\x67\x69\x6e\x2d\162\151\147\150\x74\72\x30\160\170\x3b\x22\76\x3c\x62\76\x4f\74\57\142\x3e\74\x2f\x73\x70\141\x6e\x3e\162\x61\156\x67\145\40\123\x41\115\114\x20\x53\151\x6e\147\154\145\x20\x53\x69\147\156\55\x4f\156\40\120\x72\145\155\151\165\155"), "\x6d\x6f\x5f\x73\141\x6d\x6c\x5f\x6c\157\147\157\40\x6d\x6f\137\163\x61\155\154\x5f\x69\x63\157\156");
        $TJ = JPATH_COMPONENT_ADMINISTRATOR . "\x2f\x76\151\x65\x77\163\57\x6d\x79\x61\x63\143\x6f\165\x6e\164";
        if (!file_exists($TJ)) {
            goto ll;
        }
        if (!$p6->get("\x63\157\x72\x65\x2e\x63\x72\145\x61\164\145")) {
            goto dq;
        }
        ToolbarHelper::addNew("\x6d\171\141\143\143\157\x75\156\164\x2e\x61\144\144");
        ToolbarHelper::custom("\155\x79\141\143\x63\x6f\x75\156\164\x73\56\144\x75\160\x6c\x69\143\141\164\145", "\143\157\160\x79\x2e\x70\156\147", "\x63\157\x70\x79\x5f\146\x32\56\x70\156\x67", "\x4a\124\x4f\x4f\114\x42\x41\x52\137\x44\x55\120\x4c\x49\x43\101\x54\x45", true);
        dq:
        if (!($p6->get("\143\157\x72\x65\x2e\x65\x64\x69\x74") && isset($this->items[0]))) {
            goto j2;
        }
        ToolbarHelper::editList("\155\x79\141\143\143\x6f\x75\x6e\164\x2e\145\144\x69\164");
        j2:
        ll:
        if (!$p6->get("\x63\157\162\145\56\145\x64\x69\164\x2e\x73\x74\x61\164\145")) {
            goto Zb;
        }
        if (isset($this->items[0]->state)) {
            goto sp;
        }
        if (isset($this->items[0])) {
            goto jQ;
        }
        goto At;
        sp:
        ToolbarHelper::divider();
        ToolbarHelper::custom("\x6d\x79\141\143\143\x6f\x75\156\164\163\56\x70\x75\x62\154\151\x73\x68", "\160\x75\x62\x6c\151\163\150\x2e\x70\156\147", "\160\x75\142\x6c\x69\163\150\137\x66\62\56\160\156\147", "\112\124\117\x4f\114\102\101\x52\x5f\120\x55\102\x4c\111\123\x48", true);
        ToolbarHelper::custom("\x6d\x79\141\143\143\x6f\165\156\164\x73\56\165\x6e\160\x75\142\154\151\x73\x68", "\165\x6e\160\x75\142\x6c\151\163\x68\x2e\160\156\x67", "\165\156\x70\165\142\x6c\151\163\150\x5f\x66\x32\x2e\160\x6e\147", "\x4a\x54\x4f\x4f\114\x42\x41\122\137\125\116\120\125\x42\114\x49\x53\110", true);
        goto At;
        jQ:
        ToolbarHelper::deleteList('', "\x6d\x79\141\x63\143\157\x75\156\x74\x73\x2e\x64\x65\154\145\x74\x65");
        At:
        if (!isset($this->items[0]->state)) {
            goto MR;
        }
        ToolbarHelper::divider();
        ToolbarHelper::archiveList("\155\x79\x61\143\x63\x6f\165\x6e\164\163\56\x61\162\x63\150\x69\166\x65");
        MR:
        if (!isset($this->items[0]->checked_out)) {
            goto nY;
        }
        ToolbarHelper::custom("\x6d\171\x61\143\x63\157\165\156\x74\x73\56\x63\150\x65\x63\x6b\151\x6e", "\143\150\x65\143\x6b\x69\x6e\x2e\x70\x6e\x67", "\x63\150\x65\x63\x6b\x69\156\137\146\62\x2e\160\156\x67", "\112\x54\117\117\114\x42\x41\122\x5f\103\x48\x45\x43\x4b\x49\x4e", true);
        nY:
        Zb:
        if (!isset($this->items[0]->state)) {
            goto b9;
        }
        if ($Km->get("\x66\x69\x6c\164\145\162\56\163\164\x61\164\x65") == -2 && $p6->get("\143\157\x72\145\x2e\144\145\x6c\145\x74\145")) {
            goto Nl;
        }
        if ($p6->get("\143\157\x72\x65\56\145\144\x69\x74\x2e\163\164\x61\164\x65")) {
            goto bE;
        }
        goto o4;
        Nl:
        ToolbarHelper::deleteList('', "\x6d\171\x61\143\143\x6f\x75\156\x74\x73\x2e\x64\x65\154\145\x74\x65", "\112\124\x4f\117\x4c\x42\x41\122\137\x45\x4d\120\x54\x59\137\x54\122\101\123\x48");
        ToolbarHelper::divider();
        goto o4;
        bE:
        ToolbarHelper::trash("\155\x79\x61\x63\x63\x6f\165\x6e\164\163\x2e\x74\162\141\163\150");
        ToolbarHelper::divider();
        o4:
        b9:
        if (!$p6->get("\143\157\x72\145\56\x61\x64\x6d\x69\x6e")) {
            goto GJ;
        }
        ToolbarHelper::preferences("\143\157\155\137\x6d\x69\156\x69\157\x72\141\156\147\145\x5f\x73\141\155\x6c");
        GJ:
        $this->extra_sidebar = '';
    }
    protected function getSortFields()
    {
        return array();
    }
}
