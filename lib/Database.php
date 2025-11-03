<?php
include_once 'config.php';

    class Database {
        private $db_host = DB_HOST;
        private $db_user = DB_USER;
        private $db_pass = DB_PASS;
        private $db_name = DB_NAME;
        public $pdo;

        public function __construct() {

            if(!isset($this->pdo)) {
                try {

                    $link = new PDO("mysql:host=".$this->db_host.";dbname=".$this->db_name,$this->db_user, $this->db_pass);

                    $link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    $link->exec("SET CHARACTER SET utf8");
                    $this->pdo = $link;
                } catch (PDOException $err) {
                    die("Faild to connect with Database: ".$err->getMessage());

                }


            }
        }
    }

?>