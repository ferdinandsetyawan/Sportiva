<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ModulePlaceholderController extends Controller
{
    public function show(Request $request, string $module): View
    {
        $modules = config('sportiva_nav.modules', []);

        if (! array_key_exists($module, $modules)) {
            abort(404);
        }

        $definition = $modules[$module];

        if (! $request->user()->hasRole(...$definition['roles'])) {
            abort(403, __('sportiva.errors.forbidden_message'));
        }

        return view('modules.coming-soon', [
            'moduleKey' => $module,
            'module' => $definition,
        ]);
    }
}
