<?php

declare(strict_types=1);

function getConnection()
// connect to the MySQL server
{
    // mac:
    $hostname = 'localhost';

    // windows:
    //$hostname = '127.0.0.1'; // potentially may need to use this host if localhost is not working
    
    $username = 'root';

    // mac password:
    //$password = 'root';

    // windows password
    $password = '';
    
    $database = 'bookstore';

    // mac port:
    //$port = 8889;

    // windows port:
    $port = 3306;

    return mysqli_connect($hostname, $username, $password, $database, $port);
}


// utility function
// prepare a statement with variables binded to the query
function query(string $query, array $bindings = []) {
    $connection     = getConnection();
    $statement      = mysqli_prepare($connection, $query);
    $success        = mysqli_stmt_execute($statement, $bindings);

    if(!$success) {
        //error_log('Unable to get the queried data', 1)
        return null;
    }

    $result = mysqli_stmt_get_result($statement);
    if(!$result) {
        return null;
    }

    return $result;
}
