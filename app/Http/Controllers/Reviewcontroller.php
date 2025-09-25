<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class Reviewcontroller extends Controller
{
    public function index(Request $request){
        $reviews = Review::with('book', 'user')->orderBy('created_at', 'DESC');
        
        if(!empty($request->keyword)){
            $reviews = $reviews->where('review', 'like', '%'.$request->keyword.'%');
        }
        
       $reviews = $reviews->paginate(10);
        return view('account.reviews.list', ['reviews' => $reviews]);
    }


    //This method will show the edit page for the review
    public function edit($id){
        $review = Review::findOrFail($id);
        return view('account.reviews.edit', ['review' => $review]);
    }

    //this method will update the review
    public function updateReview($id, Request $request){
        $review = Review::findOrFail($id);
        $Validator = Validator::make($request->all(), [
            'review' => 'required|min:5',
            'status' => 'required'
        ]);

        if($Validator->fails()){
            return redirect()->route('account.reviews.edit', $id)->withInput()->withErrors($Validator->errors());
        }

        $review->review = $request->review;
        $review->status = $request->status;
        $review->save();
        session()->flash('success', 'Review Updated Successfully');
        return redirect()->route('account.reviews');
    }


    //this method will delete a review
    public function deleteReview(Request $request){
        $review = Review::find($request->id);

        if($review == null){
            session()->flash('error', 'Review not found');
            return response()->json([
                'status' => false
            ]);
        } else {
            $review->delete();
            session()->flash('success', 'Review deleted successfully');
            return response()->json([
                'status' => true
            ]);
        }
    }
}
