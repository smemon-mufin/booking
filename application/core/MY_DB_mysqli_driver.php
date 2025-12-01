<?php
class MY_DB_mysqli_driver extends CI_DB_mysqli_driver {

    // PHP 8.2 Fix – prevent creation of dynamic properties
    public $failover = array();

}
