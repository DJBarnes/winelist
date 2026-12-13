<?php

namespace App\Http\Controllers;

use App\Models\Item;

/** The lists jQuery UI's autocomplete offers in the filter and form boxes. */
class AutocompleteController extends Controller
{
    public function getItemNumbers(): array
    {
        return Item::orderBy('id')->pluck('id')->all();
    }

    public function getItemDesc(): array
    {
        return Item::orderBy('name')->distinct()->pluck('name')->all();
    }

    public function getSlotLoc(): array
    {
        return Item::orderBy('slot_location')->distinct()->pluck('slot_location')->all();
    }

    public function getPackSize(): array
    {
        return Item::orderBy('pack')->distinct()->pluck('pack')->all();
    }
}
