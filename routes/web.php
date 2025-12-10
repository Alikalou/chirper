<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HelloController;
use App\Models\Post;

Route::get('/', function () {
    return view('home');
});

Route::get('/hello', [HelloController::class, 'index']);


Route::get('/posts', function () {
    // create a fake post the first time, just for testing:
    if (Post::count() === 0) {
        Post::create([
            'title' => 'My first post',
            'body' => 'This is stored in the database.',
        ]);
    }

    $posts = Post::all();

    return view('posts.index', compact('posts'));
});