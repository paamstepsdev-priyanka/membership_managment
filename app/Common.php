<?php

/**
 * The goal of this file is to allow developers a location
 * where they can overwrite core procedural functions and
 * replace them with their own. This file is loaded during
 * the bootstrap process and is called during the framework's
 * execution.
 *
 * This can be looked at as a `master helper` file that is
 * loaded early on, and may also contain additional functions
 * that you'd like to use throughout your entire application
 *
 * @see: https://codeigniter.com/user_guide/extending/common.html
 */

if (! function_exists('field_error')) {
    /**
     * Renders validation error below an input field in red text.
     *
     * @param string|array $field The field name or array of field names
     * @return string Formatted HTML error message or empty string
     */
    function field_error($field): string
    {
        $errors = session('errors') ?? (session('_ci_validation_errors') ?? []);
        if (!is_array($errors) || empty($errors)) {
            return '';
        }

        $fields = is_array($field) ? $field : [$field];
        foreach ($fields as $f) {
            if (isset($errors[$f]) && !empty($errors[$f])) {
                return '<span class="text-danger text-size-small display-block" style="margin-top: 5px; font-weight: 500;">' . esc($errors[$f]) . '</span>';
            }
        }

        return '';
    }
}
