<?php

use App\Models\FeedItem;
use Illuminate\Support\Facades\Route;


Route::get('/dtf-feed', function () {
    $items = FeedItem::orderBy('published_at', 'desc')->take(100)->get();
    return response()->json($items);
});
