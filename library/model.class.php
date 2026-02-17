<?php

// Ensure the parent class is loaded before defining Model.
// Autoloading a parent class during another autoload can be fragile.
require_once(ROOT . DS . 'library' . DS . 'sqlquery.class.php');

class Model extends SQLQuery {
    protected $_model;
    function __construct() {
        $this->connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
        $this->_model = get_class($this);
        $this->table=strtolower($this->_model).'s';
    }

    function __destruct() {
        $this->close();
    }
}
