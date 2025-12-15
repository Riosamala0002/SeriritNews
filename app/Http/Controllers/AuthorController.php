<?php

namespace App\Http\Controllers;
use App\Models\Author;

use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function show($usernname)
    {
        $author = Author::where('usernname', $usernname)->first();
        
        return view('pages.author.show', compact('author'));;
    }
}
