<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    /** Text of a query parameter; anything else, such as a list, counts as empty. */
    protected function filter(Request $request, string $name): string
    {
        $value = $request->query($name);

        return is_string($value) ? trim($value) : '';
    }
}
