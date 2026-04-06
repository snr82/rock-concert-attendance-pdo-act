<?php
require 'dbconfig.php';

if(isset($conn)){
    echo "Database connected!";
}else{
    echo "Connection failed!";
}
?>