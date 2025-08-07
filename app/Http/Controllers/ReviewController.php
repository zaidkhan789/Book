<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $reviews = Review::with('book','user')->orderBy("created_at","desc");
        if(!empty($request->keyword)){
            $reviews = $reviews->where("review","like","%".$request->keyword."%");
        }

        $reviews = $reviews->paginate(10);
        return view('account.review.list', compact('reviews'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $reviews = Review::findOrFail($id);

        return view('account.review.edit', compact('reviews'));

    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $reviews = Review::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'review' => 'required',
            'status' => 'required',
        ]);

        if( $validator->fails() ){
            return redirect()->route('account.review.edit',$id)->withInput()->withErrors($validator);
        }

        $reviews->review = $request->review;
        $reviews->status = $request->status;
        $reviews->save();

        session()->flash('success', 'Review updated successfully');

        return redirect()->route('account.review');
    }



    /**
     * Remove the specified resource from storage.
     */
    public function delete(Request $request)
    {
        $id = $request->id;

        $reviews = Review::find($id);

        if ($reviews == null) {
            session()->flash('error', 'Review not found.');
            return response()->json([
                'status' => false,
            ]);
        } else {
            $reviews->delete();
            session()->flash('success', 'Review deleted successfully');
            return response()->json([
                'status' => true,
            ]);
        }
    }

}
