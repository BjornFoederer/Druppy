<?php

use Illuminate\Support\Facades\Route;
use App\Models\Blogpost;
use App\Models\Tag;

Route::get('/', function () {
    $wandelenTag = Tag::where('name', 'Wandelen')->first();
    $wandelenBlogposts = $wandelenTag ? $wandelenTag->blogposts()->take(4)->get() : collect();

    $fietsenTag = Tag::where('name', 'Fietsen')->first();
    $fietsenBlogposts = $fietsenTag ? $fietsenTag->blogposts()->take(4)->get() : collect();

    return view('welcome', [
        'blogposts' => Blogpost::take(4)->get(),
        'tags' => Tag::take(2)->get(),
        'wandelenBlogposts' => $wandelenBlogposts,
        'fietsenBlogposts' => $fietsenBlogposts,
    ]);
});

Route::get('/post-overzicht/recent', function () {
    return view('post-overzicht', [
        'blogposts' => Blogpost::orderBy('created_at', 'desc')->get(),
        'tags' => Tag::all(),
        'tag' => null,
    ]);
});

Route::get('/post-overzicht/{name}', function ($name) {
    $tag = Tag::where('name', $name)->firstOrFail();

    $blogposts = Blogpost::whereHas('tags', function ($query) use ($tag) {
        $query->where('tag_id', $tag->id);
    })->get();

    return view('post-overzicht', [
        'blogposts' => $blogposts,
        'tags' => Tag::all(),
        'tag' => $tag,
    ]);
});

Route::get('/blogpost/{id}', function ($id) {
    $blogpost = Blogpost::findOrFail($id);

    return view('blogpost', [
        'blogposts' => $blogpost,
    ]);
});
