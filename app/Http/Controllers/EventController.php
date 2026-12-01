<?php

namespace App\Http\Controllers;

use App\Models\Event;
//use App\Models\EntreeTag;
use App\Models\Tag;
//use App\Models\Review;
//
//use Auth;
////use http\Env\Response;
use Illuminate\Http\Request;


class EventController extends Controller
{

    public function create() {
        $tags = Tag::all();

        return view('events.create', compact('tags'));

    }

    public function store(Request $request) {
        request()->validate([
//            'name' => ['required', 'string', 'max:255'],
//            'description' => ['required', 'string'],
//            'creators' => ['required', 'string', 'max:255'],
//            'seasons' => ['required', 'integer', 'min:1'],
//            'avg_episode_length' => ['required', 'integer', 'min:1'],
//            'age_rating' => ['required', 'integer', 'min:1'],
//            'release_date' => ['required', 'date'],
//            'finale_date' => ['required', 'date'],
//            'img_link' => ['required', 'image', 'max:2048'],
        ]);


//        $entree = new Event();
//        $entree->user_id = Auth::user()->id;
//        $entree->name = $request->input('name');
//        $entree->description = $request->input('description');
//        $entree->creators = $request->input('creators');
//        $entree->seasons = $request->input('seasons');
//        $entree->avg_episode_length = $request->input('avg_episode_length');
//        $entree->age_rating = $request->input('age_rating');
//        $entree->release_date = $request->input('release_date');
//        $entree->finale_date = $request->input('finale_date');
//        $entree->is_active = true;
//
//        $nameOfFile = $request->file('img_link')->storePublicly('public/entree_images', 'public');
//        $entree->img_link = $nameOfFile; //to store the link to the image in the DB

//        dd($entree);

//        $entree->save();

//        dd($request->input('tags'));
//        if ($request->input('tags') != null) {
//            foreach ($request->input('tags') as $tag) {
//                $entree_tag = new EntreeTag();
//                $entree_tag->entree_id = $entree->id;
//                $entree_tag->tag_id = $tag;
//                $entree_tag->save();
//            }
//        }


        return view('events.varification-que');
    }


}


