<?php

class Ocidb
{
    public $db;
    public function __construct($conf) {
        $this->db = oci_connect($conf['username'],$conf['password'],$conf['connectionstring']);
        if(!$this->db) {
            $err = oci_error();
            throw new Exception('Could not establish a connection: ' . $err['message'], 1);
        };
    }

    public function query($sql,$params=[]){
        try {
            $stmt = oci_parse($this->db,$sql);

            // $errors[] =  new AWError('DEBUG001','SQL: ' . $strSQL);

            if (!$stmt) {
                $err = oci_error($stmt);
                throw new Exception('AE003: Query failed: ' . $err['message'],1);
            }
            foreach ($params as $key => $value) {
                oci_bind_by_name($stmt, ":".$key, $value);
            }

            // Execute the statement
            if (!oci_execute($stmt)) {
                $error = oci_error($stmt);
                throw new Exception("Failed to execute statement: " . $error['message']);
            }

            if (!preg_match('/^\s*(SELECT|WITH)/i', $sql)) {
                return true;
                // return "NOT A SELECT: ".$sql;
            }

            $rows = [];
            while ($row = oci_fetch_assoc($stmt)) {
                $rows[] = $row;
            }
            $res = new stdClass();
            $res->rows = $rows;
            $res->row = $rows?$rows[0]:array();

            // Free the statement and close the connection
            oci_free_statement($stmt);
            
            return $res;
        } catch (Exception $e) {
            print_r("Error DB");
            throw $e;
        }
    }

    public function prepare($sql){
        try {
            $stmt = oci_parse($this->db,$sql);

            // $errors[] =  new AWError('DEBUG001','SQL: ' . $strSQL);

            if (!$stmt) {
                $err = oci_error($stmt);
                throw new Exception('AE003: Query failed: ' . $err['message'],1);
            }
            return $stmt;
        } catch (Exception $e) {
            print_r("Error DB");
            throw $e;
        }
    }

    public function execute($stmt,$sql){
        try {
            // Execute the statement
            if (!oci_execute($stmt)) {
                $error = oci_error($stmt);
                throw new Exception("Failed to execute statement: " . $error['message']);
            }

            if (!preg_match('/^\s*(SELECT|WITH)/i', $sql)) {
                return true;
                // return "NOT A SELECT: ".$sql;
            }

            $rows = [];
            while ($row = oci_fetch_assoc($stmt)) {
                $rows[] = $row;
            }
            $res = new stdClass();
            $res->rows = $rows;
            $res->row = $rows?$rows[0]:array();

            // Free the statement and close the connection
            oci_free_statement($stmt);
            
            return $res;
        } catch (Exception $e) {
            print_r("Error DB");
            throw $e;
        }
    }

    public function close(){
        oci_close($this->db);
    }
}