<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WelcomeText;
use Illuminate\Http\Request;

class WelcomeTextController extends Controller
{
    protected $ROUTE_AND_VIEW = 'admin.WelcomeTexts.';

    public function index()
    {
        $welcomeTexts = WelcomeText::paginate(15);
        return view('admin.welcome-text.index', compact('welcomeTexts'));
    }

    public function create()
    {
        return view('admin.welcome-text.create');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'title'   => 'required|max:256',
            'content' => 'required',
            'status'  => 'required|in:Active,Inactive',
        ]);

        WelcomeText::create([
            'title'   => $request->title,
            'content' => $request->content,
            'status'  => $request->status,
        ]);

        return redirect(route($this->ROUTE_AND_VIEW.'index'))->with('success', 'WelcomeText create successfully');
    }

    public function edit(string $id)
    {
        $welcomeText = WelcomeText::find($id);
        return view('admin.welcome-text.edit', compact('welcomeText'));
    }

    public function update(Request $request, string $id)
    {
        $this->validate($request, [
            'title'   => 'required|max:256',
            'content' => 'required',
            'status'  => 'required|in:Active,Inactive',
        ]);

        $data = WelcomeText::find($id);

        if ($data) {
            $data->update([
                'title'   => $request->title,
                'content' => $request->content,
                'status'  => $request->status,
            ]);
            return redirect(route($this->ROUTE_AND_VIEW.'index'))->with('success', 'WelcomeText update successfully');
        } else {
            return redirect(route($this->ROUTE_AND_VIEW.'index'))->with('warning', 'Something went wrong. Please try again !!');
        }
    }

    public function destroy(string $id)
    {
        $data = WelcomeText::find($id);
        if ($data) {
            $data->delete();
            return redirect(route($this->ROUTE_AND_VIEW.'index'))->with('success', 'WelcomeText delete successfully');
        } else {
            return redirect(route($this->ROUTE_AND_VIEW.'index'))->with('warning', 'Something went wrong. Please try again !!');
        }
    }
}
