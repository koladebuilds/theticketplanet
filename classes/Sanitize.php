<?php
    class Sanitize 
    {
        public static function clean($property){
            $sanitize = addslashes($property);
            $sanitize = htmlentities($sanitize);
            $sanitize = trim($sanitize);
            return $sanitize;
        }
    }
?>