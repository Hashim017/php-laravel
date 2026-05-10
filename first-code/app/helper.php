<?php

if(!function_exists('formatted_print'))
{
    function formatted_print($data)
    {
        echo '<pre>';
        print_r($data);
        echo '</pre>';
    }

    if(!function_exists('formatted_date'))
    {
        function formatted_date($date, $format)
        {
            return date($format, strtotime($date));
        }
    }
}