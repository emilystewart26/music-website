<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
    $news = [
        [
            'title' => 'Summer Sale on Guitars',
            'excerpt' => 'Up to 30% off electric and acoustic guitars all month long!',
            'date' => '2025-09-01',
            'slug' => 'summer-sale-on-guitars',
        ],
        [
            'title' => 'New Piano Arrivals',
            'excerpt' => 'We just received the latest Yamaha keyboards and digital pianos.',
            'date' => '2025-08-25',
            'slug' => 'new-piano-arrivals',
        ],
        [
            'title' => 'Drum Workshop Event',
            'excerpt' => 'Join us for a free drum clinic with top local percussionists.',
            'date' => '2025-08-15',
            'slug' => 'drum-workshop-event',
        ],
    ];

    return view('news', ['news' => $news]);
}

public function show($slug)
{
    return view('news-show', ['slug' => $slug]);
}


}