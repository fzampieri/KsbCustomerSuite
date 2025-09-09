<?php
/**
 * @package    KsbComponent
 *
 * @author     grant <your@email.com>
 * @copyright  A copyright
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @link       http://your.url.com
 */

defined('_JEXEC') or die;

/**
 * KsbComponent script file.
 *
 * @package   KsbComponent
 * @since     1.0.0
 */
class Com_KsbComponentInstallerScript {
    /**
     * Constructor
     *
     * @param JInstallerAdapter $adapter The object responsible for running this script
     */
    public function __construct(JInstallerAdapter $adapter) {
    }

    /**
     * Called before any type of action
     *
     * @param string $route Which action is happening (install|uninstall|discover_install|update)
     * @param JInstallerAdapter $adapter The object responsible for running this script
     *
     * @return  boolean  True on success
     */
    public function preflight($route, JInstallerAdapter $adapter) {
    }

    /**
     * Called after any type of action
     *
     * @param string $route Which action is happening (install|uninstall|discover_install|update)
     * @param JInstallerAdapter $adapter The object responsible for running this script
     *
     * @return  boolean  True on success
     */
    public function postflight($route, JInstallerAdapter $adapter) {
    }

    /**
     * Called on installation
     *
     * @param JInstallerAdapter $adapter The object responsible for running this script
     *
     * @return  boolean  True on success
     */
    public function install(JInstallerAdapter $adapter) {
    }

    /**
     * Called on update
     *
     * @param JInstallerAdapter $adapter The object responsible for running this script
     *
     * @return  boolean  True on success
     */
    public function update(JInstallerAdapter $adapter) {
    }

    /**
     * Called on uninstallation
     *
     * @param JInstallerAdapter $adapter The object responsible for running this script
     */
    public function uninstall(JInstallerAdapter $adapter) {
    }
}
