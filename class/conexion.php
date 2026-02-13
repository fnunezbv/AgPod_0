<?php

class Conexion
{
    public
    function conectar(): mysqli
    {
        if (!defined(constant_name: 'DB_HOST')) {
            define(constant_name: 'DB_HOST', value: 'localhost');
            define(constant_name: 'DB_USER', value: 'root');
            define(constant_name: 'DB_PASS', value: '');
            define(constant_name: 'DB_NAME', value: 'AgendaPodologo');
            define(constant_name: 'DB_PORT', value: 3306);
        }
        // $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
        $mysqli = new mysqli(hostname: DB_HOST, username: DB_USER, password: DB_PASS, database: DB_NAME);

        if ($mysqli->connect_errno) {
            header(header: 'Location: offline.html');
        }
        $mysqli->set_charset(charset: 'utf8');

        return $mysqli;
    }

    public
    function comillas_inteligentes(
        $valor
    ): mixed {
        $mysqli = new mysqli(hostname: DB_HOST, username: DB_USER, password: DB_PASS, database: DB_NAME);
        //"localhost", "username", "password", "database"
        if (htmlspecialchars(string: $valor)) { //get_magic_quotes_gpc()
            $valor = stripslashes(string: $valor);
        }
        if (!is_numeric(value: $valor)) {
            $valor = "'" . $mysqli->real_escape_string(string: $valor) . "'";
        }
        return $valor;
    }

    public function getData($sql): array
    {
        $data = [];
        $result = mysqli_query(mysql: $this->conectar(), query: $sql);
        $error = mysqli_error(mysql: $this->conectar());

        if (empty($error)) {
            if (mysqli_num_rows(result: $result) > 0) {
                while ($row = mysqli_fetch_assoc(result: $result)) {
                    array_push( $data,$row);
                }
            }
        } else {
            throw new Exception(message: $error);
        }
        return $data;
    }

    public function numRows($sql)
    {
        $result = mysqli_query(mysql: $this->conectar(), query: $sql);
        $error = mysqli_error(mysql: $this->conectar());

        if (empty($error)) {
            return mysqli_num_rows(result: $result);
        } else {
            throw new Exception(message: $error);
        }
    }

    public function getDataSingle($sql)
    {
        $result = mysqli_query(mysql: $this->conectar(), query: $sql);
        $error = mysqli_error(mysql: $this->conectar());

        if (empty($error)) {
            if (mysqli_num_rows(result: $result) > 0) {
                return mysqli_fetch_assoc(result: $result);
            }
        } else {
            throw new Exception(message: $error);
        }
        return null;
    }

    public function getDataSingleProp($sql, $prop)
    {
        $result = mysqli_query(mysql: $this->conectar(), query: $sql);
        $error = mysqli_error(mysql: $this->conectar());

        if (empty($error)) {
            if (mysqli_num_rows(result: $result) > 0) {
                $data = mysqli_fetch_assoc(result: $result);
                return $data[$prop];
            }
        } else {
            throw new Exception(message: $error);
        }
        return null;
    }

    public function executeInstruction($sql)
    {
        $success = mysqli_query(mysql: $this->conectar(), query: $sql);
        $error = mysqli_error(mysql: $this->conectar());

        if (empty($error)) {
            return $success;
        } else {
            throw new Exception(message: $error);
        }
    }

    public function close()
    {
        mysqli_close(mysql: $this->conectar());
    }

    public function getLastId()
    {
        return mysqli_insert_id(mysql: $this->conectar());
    }
}
