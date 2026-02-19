<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\SiteContent;

class SiteContentController extends Controller
{
    public function index()
    {
        $content = SiteContent::first();
        return response()->json($content ? $content->data : []);
    }

    public function update(Request $request)
    {
        $content = SiteContent::firstOrNew();
        $content->data = $request->all();
        $content->save();

        return response()->json(['success' => true]);
    }

    public function upload(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name = time().'.'.$image->getClientOriginalExtension();
            $path = $image->storeAs('projects', $name, 'public');
            
            return response()->json([
                'url' => asset('storage/' . $path)
            ]);
        }

        return response()->json(['error' => 'No image uploaded'], 400);
    }
}
