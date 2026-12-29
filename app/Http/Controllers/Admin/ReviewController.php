<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;

class ReviewController extends Controller
{
    public function index()
    {
        return view('admin.reviews', [
            'reviews' => Review::with(['product', 'user'])->orderBy('approved')->latest()->paginate(30),
        ]);
    }

    public function toggle(Review $review)
    {
        $review->update(['approved' => ! $review->approved]);

        return back();
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return back()->with('succes', 'Avis supprimé.');
    }
}
