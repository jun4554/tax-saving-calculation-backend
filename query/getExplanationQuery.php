<?php

function getExplanationQuery() {

    return "
        SELECT 
            name, 
            text, 
            reference_url
        FROM explanation
        WHERE id = :id
    ";
}

?>