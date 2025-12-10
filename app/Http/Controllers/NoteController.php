<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;

class NoteController extends Controller
{
public function store(Request $request){
    Note::create([
        'title'       => $request->title,
        'description' => $request->description,
        'priority'    => $request->priority,
        'is_change'   => $request->is_change,
    ]);
}
}