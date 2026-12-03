<?php
declare(strict_types=1);

function throwEntityNotFoundError(?string $entity=null) {
    http_response_code(404);
    if(!$entity) {
        $entity = "Entity";
    }
    echo '<h1 style="color:red">Error!</h1>';
    echo '<p>'.$entity.' is not found in our database!</p>';
    echo '<a href="index.php">Go home</a><br>';   
}