<?php

/**
 * AppForm class
 * used for form class error
 */
class AppForm{

    public static function className($errors, $field)
    {
        return $errors->has($field) ? "has-danger" : "";
    }

    public static function message($errors, $field)
    {
        if ($errors->has($field))
        {
            return "<small class='form-control-feedback'>" . $errors->first($field) . "</small>";
        }
    }
}
