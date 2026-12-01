<?php

namespace App\Http\Controllers;

//use App\Models\Entree;
//use App\Models\EntreeTag;
use App\Models\Tag;
//use App\Models\Review;
//
//use Auth;
////use http\Env\Response;
//use Illuminate\Http\Request;


class EventController extends Controller
{

    public function create() {
        $tags = Tag::all();

        return view('events.create', compact('tags'));


    }




}


