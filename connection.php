<?php 

class Connection {
    private $hostname = "localhost";
    private $username = "erzy";
    private $password = "erzy123";
    private $dbname = "stayerr";

    public function connect(){
        return new mysqli($this->hostname,$this->username,$this->password,$this->dbname);
    }
}

?>