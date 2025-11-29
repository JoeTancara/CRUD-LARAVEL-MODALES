<?php
namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menu = Menu::all();
        return view('menu.index', compact('menu'));
    }

    public function store(Request $request)
    {
        Menu::create($request->all());
        return back();
    }

    public function update(Request $request, Menu $menu)
    {
        $menu->update($request->all());
        return back();
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();
        return back();
    }
}
