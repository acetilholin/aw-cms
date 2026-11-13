<?php

namespace App\Http\Controllers;

use App\Extra;
use Illuminate\Http\Request;

class ExtraController extends Controller
{
    public function store(Request $request)
    {
        Extra::create($this->validated($request));

        return redirect()->route('reservations')->with('info', 'Dodatek je dodan');
    }

    public function edit(Request $request)
    {
        return response()->json(['extra' => Extra::findOrFail($request->id)], 200);
    }

    public function update(Request $request)
    {
        $extra = Extra::findOrFail($request->input('id'));
        $extra->update($this->validated($request));

        return redirect()->route('reservations')->with('info', 'Dodatek je posodobljen');
    }

    public function destroy($id)
    {
        Extra::findOrFail($id)->delete();

        return redirect()->route('reservations')->with('info', 'Dodatek je odstranjen');
    }

    private function validated(Request $request)
    {
        $request->merge(['price' => str_replace(',', '.', (string) $request->input('price'))]);

        return $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);
    }
}
