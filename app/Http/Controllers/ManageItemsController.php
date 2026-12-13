<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ManageItemsController extends Controller
{
    public function getItems(Request $request): View
    {
        $items = Item::allByFilter(
            $request->session()->get('itemSearchItemNumber'),
            $request->session()->get('itemSearchItemName'),
            $request->session()->get('itemSearchSlotLocation'),
            $request->session()->get('itemSearchPackSize'),
        );

        return view('manageItemsView')->with('allItems', $items);
    }

    public function postItems(Request $request): RedirectResponse
    {
        $request->session()->put('itemSearchItemNumber', $request->input('itemNumber'));
        $request->session()->put('itemSearchItemName', $request->input('itemName'));
        $request->session()->put('itemSearchSlotLocation', $request->input('slotLocation'));
        $request->session()->put('itemSearchPackSize', $request->input('packSize'));

        return redirect('items');
    }

    public function getAddNewItem(): View
    {
        return view('addNewItem');
    }

    public function postAddNewItem(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), $this->rules(Rule::unique('item', 'id')));
        if ($validator->fails()) {
            return redirect('items')
                ->with('error_message', 'You Janked it up! '.$validator->errors()->first());
        }

        Item::create($this->fields($request));

        return redirect('items')
            ->with('message', 'Item Added Successfully');
    }

    /** Clicking a row posts its id here. */
    public function postEditItem(Request $request): View|RedirectResponse
    {
        $editItemModel = Item::find((string) $request->input('id'));
        if ($editItemModel === null) {
            return redirect('items')->with('error_message', 'That item no longer exists.');
        }

        return view('editItem')->with('itemInfo', $editItemModel);
    }

    /** Back to the edit page after a failed update, with the error. */
    public function getErrorEditItem(Request $request): View|RedirectResponse
    {
        $editItemModel = Item::find((string) $request->session()->get('itemObject'));
        if ($editItemModel === null) {
            return redirect('items');
        }

        return view('editItem')->with('itemInfo', $editItemModel);
    }

    public function postUpdateItem(Request $request): RedirectResponse
    {
        $updateItem = Item::find((string) $request->input('itemNumber'));
        if ($updateItem === null) {
            return redirect('items')->with('error_message', 'That item no longer exists.');
        }

        $validator = Validator::make($request->all(), $this->rules());
        if ($validator->fails()) {
            return redirect('edititem')
                ->with('error_message', 'You Janked it up! '.$validator->errors()->first())
                ->with('itemObject', $updateItem->id);
        }

        $updateItem->update($this->fields($request));

        return redirect('items')
            ->with('message', 'Item Updated Successfully');
    }

    /** The delete button the original README planned for "a future release". */
    public function postDeleteItem(Request $request): RedirectResponse
    {
        $deleteItem = Item::find((string) $request->input('id'));
        if ($deleteItem === null) {
            return redirect('items')->with('error_message', 'That item no longer exists.');
        }

        $deleteItem->delete();

        return redirect('items')
            ->with('message', 'Item Deleted Successfully');
    }

    private function rules(mixed ...$extraIdRules): array
    {
        return [
            'itemNumber' => ['required', 'string', 'max:10', ...$extraIdRules],
            'itemName' => ['required', 'string', 'max:80'],
            'slotLocation' => ['nullable', 'string', 'max:8'],
            'packSize' => ['nullable', 'string', 'max:20'],
        ];
    }

    private function fields(Request $request): array
    {
        return [
            'id' => $request->string('itemNumber')->trim()->value(),
            'name' => $request->string('itemName')->trim()->value(),
            'slot_location' => $request->string('slotLocation')->trim()->value(),
            'pack' => $request->string('packSize')->trim()->value(),
        ];
    }
}
