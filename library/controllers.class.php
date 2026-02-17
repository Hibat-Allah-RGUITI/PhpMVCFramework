<?php

class Controller {
    protected object|null $_model = null;
    protected string $_modelName = '';
    protected string $_controller = '';
    protected string $_action = '';
    protected Template $_template;

    function __construct($model, $controller, $action) {
        $this->_modelName = (string)$model;
        $this->_controller = (string)$controller;
        $this->_action = (string)$action;

        // Instantiate the model and store it on a declared property to avoid
        if ($this->_modelName !== '' && class_exists($this->_modelName)) {
            $modelClass = $this->_modelName;
            $this->_model = new $modelClass();
        }

        $this->_template = new Template($this->_controller, $this->_action);
    }

    function set($name, $value) {
        $this->_template->set($name, $value);
    }

    function getModel() {
        return $this->_model;
    }

    function __destruct() {
        $this->_template->render();
    }
}