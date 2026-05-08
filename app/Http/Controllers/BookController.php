<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index() {
        return Book::with('category')->get();
    }
    
    public function search(Request $request) {
        $q = $request->q;
        return Book::with('category')
            ->where('title', 'like', "%$q%")
            ->orWhere('author', 'like', "%$q%")
            ->orWhere('isbn', 'like', "%$q%")
            ->get();
    }
}