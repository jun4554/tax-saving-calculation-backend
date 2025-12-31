<?php

function getSelectItemQuery() {

    return "
        SELECT
            value
        FROM selectItem
        WHERE id = :id AND del_flg = 0
    ";
}

?>