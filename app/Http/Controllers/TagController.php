<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\Issue;
use App\Http\Requests\StoreTagRequest;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::all();
        return view('tags.index', compact('tags'));
    }

    public function store(StoreTagRequest $request)
    {
        Tag::create($request->validated());
        return redirect()->route('tags.index')->with('success', 'Tag created!');
    }

    public function attach(Request $request, Issue $issue)
    {
        $issue->tags()->syncWithoutDetaching([$request->tag_id]);
        return response()->json(['success' => true, 'tag' => Tag::find($request->tag_id)]);
    }

    public function detach(Issue $issue, Tag $tag)
    {
        $issue->tags()->detach($tag->id);
        return response()->json(['success' => true]);
    }
}