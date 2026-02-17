<?php

class SQLQuery {
    protected string $table = '';
    private ?PDO $_dbhandle = null;
    private ?PDOStatement $_statement = null;

    function connect($host, $user, $pass, $dbname) {
        try {
            $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
            $this->_dbhandle = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            throw new Exception("Connection failed: " . $e->getMessage());
        }
    }

    function disconnect() {
        $this->_dbhandle = null;
        $this->_statement = null;
    }

    function close() {
        $this->disconnect();
    }

    function selectAll() {
        $sql = "SELECT * FROM $this->table";
        $stmt = $this->_dbhandle->prepare($sql);
        $stmt->execute();
        $this->_statement = $stmt;
        return $stmt->fetchAll();
    }

    function select($id = null) {
        if ($id === null) {
            return $this->selectAll();
        }
        $sql = "SELECT * FROM $this->table WHERE id = :id";
        $stmt = $this->_dbhandle->prepare($sql);
        $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
        $stmt->execute();
        $this->_statement = $stmt;
        return $stmt->fetch();
    }

    /**
     * Runs an SQL statement.
     *
     * - For SELECT-like queries: returns an array of rows (or a single row when $singleResult=1).
     * - For INSERT/UPDATE/DELETE: returns affected row count.
     */
    function query($query, $params = [], $singleResult = 0) {
        if ($this->_dbhandle === null) {
            throw new Exception('No database connection.');
        }

        $stmt = $this->_dbhandle->prepare($query);
        $stmt->execute($params);
        $this->_statement = $stmt;

        if (preg_match('/^\\s*(SELECT|SHOW|DESCRIBE|EXPLAIN|PRAGMA)\\b/i', $query)) {
            if ($singleResult) {
                return $stmt->fetch();
            }
            return $stmt->fetchAll();
        }

        return $stmt->rowCount();
    }

    function getNumRows() {
        return $this->_statement ? $this->_statement->rowCount() : 0;
    }

    function freeResult() {
        $this->_statement = null;
        return true;
    }

    function getError() {
        // PDO throws exceptions when ATTR_ERRMODE is ERRMODE_EXCEPTION.
        return null;
    }
}