<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Business;

trait ResolvesBusiness
{
    /** The signed-in user's business (each account owns exactly one). */
    protected function business(): Business
    {
        return Business::where('user_id', auth()->id())->firstOrFail();
    }
}
