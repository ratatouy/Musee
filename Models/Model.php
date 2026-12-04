<?php




class Repository {
    protected PDO $pdo;

    protected $env;

    public function __construct() {

        $this->env = parse_ini_file('../.env');

        $sgbd = "mysql";
        $host = $this->env["HOST"];
        $port = 3306;
        $charset = "UTF8";
        $user = $this->env["USER"];
        $pass = $this->env["PASSWD"];
        $db = "ndi";
        try {
            $this->pdo = new pdo(
                "$sgbd:host=$host;port=$port;dbname=$db;charset=$charset",
                $user,
                $pass,
                array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)
            );
        } catch (PDOException $e) {
            // PROD NOT DO
            if (!$this->env["PROD"]) {
                echo $e->getCode();
                echo $e->getMessage();
            }
        }

    }

}