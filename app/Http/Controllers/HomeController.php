<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Review;
use Illuminate\Support\Facades\validator;
use Illuminate\Support\Facades\Auth;


class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $books = Book::orderBy('created_at', 'DESC');

        if (!empty($request->keyword)) {
            $books->where('title', 'like', '%'.$request->keyword.'%');
        }

        $books = $books->where('status',1)->paginate(8);

        return view('home', compact('books'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * SaveReview a newly created resource in storage.
     */
    public function SaveReview(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'review' => 'required|min:10',
            'rating' => 'required',
        ]);

        if ($validator->fails()){
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ]);
        }

        $countReview = Review::where('user_id',Auth::user()->id)->where('book_id',$request->book_id)->count();

        if($countReview > 0){
            session()->flash('error', 'You already submitted a review.');
            return response()->json([
                'status' => true,
            ]);
        }

        $review = new Review();
        $review->review = $request->review;
        $review->rating = $request->rating;
        $review->user_id = Auth::user()->id;
        $review->book_id = $request->book_id;
        $review->save();

        session()->flash('success', 'Review submitted successfully.');

        return response()->json([
            'status' => true,
        ]);

    }

    /**
     * Display the specified resource.
     */
    public function detail(string $id)
    {
        $book = Book::with(['reviews.user', 'reviews' => function($query){
            $query->where('status',1);
        }])->findOrFail($id);

        if($book->status == 0){
            abort(404);
        }
        $relatedbooks = Book::where('status',1)->take(3)->where('id','!=',$id)->inRandomOrder()->get();

        return view('book-detail', compact('book','relatedbooks'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
