<?php

    function conexion(){

    $host = "host=dpg-d71v6p75gffc7384dsjg-a.oregon-postgres.render.com";
    $port = "port=5432";
    $dbname = "dbname=testcloud";
    $user = "user=testcloud_user";
    $password = "password=1tquJAF4BhJljwwLMLcTU4E3fV1S68qd";

    $db = pg_connect("$host $port $dbname $user $password");

    return $db;
}
?>