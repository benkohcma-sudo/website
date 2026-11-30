<?php
/*
| Coaching Workshop (Leading with Impact) and Talk That Helps.
|
| Paste these lines into routes/web.php, ABOVE any catch-all page route such as
|     Route::get('/pages/{slug}', ...)
| otherwise that route answers first.
|
| The Coaching Workshop URL already exists on the site. Either point its existing
| route at the new view (the line below), or keep the existing route and swap its
| view's content for the content of workshops/leading-with-impact.blade.php.
*/

use Illuminate\Support\Facades\Route;

Route::view('/coaching-skill-training-course-and-workshop', 'workshops.leading-with-impact')->name('coaching-workshop');
Route::view('/pages/talk-that-helps', 'workshops.talk-that-helps')->name('talk-that-helps');
