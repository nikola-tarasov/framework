<?php

/**
 * @param $data
 * @return $data
 *
 * Функция для debug
 */
function dd($data)
{
    echo '<pre>';

    var_dump($data);

    echo '</pre>';
}