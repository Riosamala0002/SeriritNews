<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsApiController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => true,
            'message' => 'Data berita berhasil diambil',
            'data' => News::latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'content'     => 'required',
            'author_id'   => 'required|exists:authors,id',
            'category_id' => 'required|exists:newscategories,id',
            'is_featured' => 'nullable|boolean',
            'thumnail'    => 'nullable|string',
        ]);

        // slug unik
        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug;
        $count = 1;

        while (News::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $count;
            $count++;
        }

        $news = News::create([
            'title'       => $validated['title'],
            'slug'        => $slug,
            'content'     => $validated['content'],
            'author_id'   => $validated['author_id'],
            'category_id' => $validated['category_id'],
            'is_featured' => $validated['is_featured'] ?? 0,
            'thumnail'    => $validated['thumnail'] ?? 'thumnails/default.jpg',
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Berita berhasil ditambahkan',
            'data'    => $news
        ], 201);
    }

    public function destroy($id)
{
    $news = News::find($id);

    if (!$news) {
        return response()->json([
            'status' => false,
            'message' => 'Berita tidak ditemukan'
        ], 404);
    }

    $news->delete();

    return response()->json([
        'status' => true,
        'message' => 'Berita berhasil dihapus'
    ], 200);
}

}

