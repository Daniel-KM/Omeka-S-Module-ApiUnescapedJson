<?php declare(strict_types=1);

namespace ApiUnescapedJson;

use Omeka\Module\AbstractModule;

/**
 * Override the API JSON renderer to output unescaped unicode
 * and slashes, support pretty_print and the event
 * "api.output.serialize".
 *
 * @copyright Daniel Berthereau, 2018-2026
 * @license http://www.cecill.info/licences/Licence_CeCILL_V2.1-en.txt
 */
class Module extends AbstractModule
{
    public function getConfig()
    {
        return include __DIR__ . '/config/module.config.php';
    }
}
