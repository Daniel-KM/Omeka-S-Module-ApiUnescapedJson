Api Unescaped Json (module for Omeka S)
=======================================

> __New versions of this module and support for Omeka S version 3.0 and above
> are available on [GitLab], which seems to respect users and privacy better
> than the previous repository.__

[Api Unescaped Json] is a module for [Omeka S] that overrides the default API
JSON renderer to output readable, unescaped JSON.

The JSON standard does not require escaping anything except `"`, `\` and control
characters. But PHP and Laminas escape many other characters by default: tags,
ampersand, apostrophe and overall slashes `/` and unicode characters, making
JSON unreadable in many cases, whereas it's designed to be readable by both
people and machines ([#1493]).

This module makes the API output use `JSON_UNESCAPED_SLASHES`, `JSON_UNESCAPED_UNICODE`
and `JSON_UNESCAPED_LINE_TERMINATORS`, and adds support for `pretty_print` in a
single encoding pass.

It also provides an event `api.output.serialize` that allows other modules to
transform the API JSON output.

**WARNING**: Of course, when the output is used inside HTML, it must be escaped.


Installation
------------

See general end user documentation for [installing a module].

* From the zip

Download the last release [ApiUnescapedJson.zip] from the list of releases, and
uncompress it in the `modules` directory.

* From the source and for development

If the module was installed from the source, rename the name of the folder of
the module to `ApiUnescapedJson`.

Then install it like any other Omeka module and follow the config instructions.


Warning
-------

Use it at your own risk.

It's always recommended to backup your files and your databases and to check
your archives regularly so you can roll back if needed.


License
-------

This module is published under the [CeCILL v2.1] license, compatible with
[GNU/GPL] and approved by [FSF] and [OSI].


Copyright
---------

* Copyright Daniel Berthereau, 2018-2026 (see [Daniel-KM] on GitLab)

This module was extracted from the module [Next].


[Omeka S]: https://omeka.org/s
[Api Unescaped Json]: https://gitlab.com/Daniel-KM/Omeka-S-module-ApiUnescapedJson
[Next]: https://gitlab.com/Daniel-KM/Omeka-S-module-Next
[#1493]: https://github.com/omeka/omeka-s/issues/1493
[installing a module]: https://omeka.org/s/docs/user-manual/modules/#installing-modules
[CeCILL v2.1]: https://www.cecill.info/licences/Licence_CeCILL_V2.1-en.html
[GNU/GPL]: https://www.gnu.org/licenses/gpl-3.0.html
[FSF]: https://www.fsf.org
[OSI]: http://opensource.org
[GitLab]: https://gitlab.com/Daniel-KM
[Daniel-KM]: https://gitlab.com/Daniel-KM "Daniel Berthereau"
