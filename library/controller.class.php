<?php
// Backwards-compatibility shim:
// The autoloader expects `library/controller.class.php` for class `Controller`,
// but the original file in this project is named `controllers.class.php`.
require_once(ROOT . DS . 'library' . DS . 'controllers.class.php');

