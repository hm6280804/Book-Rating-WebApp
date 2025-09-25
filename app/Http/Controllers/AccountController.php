<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AccountController extends Controller
{
    //This method will show the register page
    public function register(){
        return view('account.register');
    }


    //This method will reigster a user
    public function processRegister(Request $request){
        // dd($request->all());
        $validator = Validator::make($request->all(),[
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:3|confirmed',
            'password_confirmation' => 'required'
        ]);

        if($validator->fails()){
            return redirect()->route('account.register')->withInput()->withErrors($validator);
        }

        //Now Register the user

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->save();

        //redirect to the login page after successful registration
        return redirect()->route('account.login')->with('success', 'Account Registered Successfully');

    }

    //This method will return the login page
    public function login(){
        return view('account.login');
    }

    //This method will authenticate/login a user
    public function authenticate(Request $request){
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if($validator->fails()){
            return redirect()->route('account.login')->withInput()->withErrors($validator);
        }

        //now check for credentials in db
        if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){
            return redirect()->route('account.profile');
        } else {
            return redirect()->route('account.login')->with('error', 'Either Email or password is incorrect');
        }
    }


    //this method will return the dashboard upon successfull login
    public function profile(){
        $user = User::find(Auth::user()->id);
        // dd($user);
        return view('account.profile', ['user' => $user]);
    }


    //this method will update the user profile
    public function updateProfile(Request $request){
        // dd($request->all());
        $rules = [
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email,' . Auth::user()->id,
        ];

        if(!empty($request->image)){
            $rules['image'] = 'image';
        }
        
        $validator = Validator::make($request->all(), $rules);

        if($validator->fails()){
            return redirect()->route('account.profile')->withInput()->withErrors($validator);
        }

        $user = User::find(Auth::user()->id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        if(!empty($request->image)){
            File::delete(public_path('uploads/profile/' . $user->image));
            $image = $request->image;
            $ext = $image->getClientOriginalExtension();
            $imageName = time() .'.'.$ext;
            $image->move(public_path('uploads/profile'), $imageName);
            $user->image = $imageName;
            $user->save();
        }

        return redirect()->route('account.profile')->with('success', 'user updated successfully');
    }

    //This method will logout a user
    public function logout(){
        Auth::logout();
        return redirect()->route('account.login');
    }


    //this method will show only the logged in user reviews
    public function myReviews(Request $request){
        $reviews = Review::with('book')->where('user_id', Auth::user()->id);
        if(!empty($request->keyword)){
            $reviews = $reviews->where('review', 'like', '%'.$request->keyword.'%');
        }
        $reviews = $reviews->orderBy('created_at', 'DESC')->paginate(5);

        return view('account.myReviews', ['reviews' => $reviews]);
    }


    //this method will udpate the review
    public function editReview($id){
        $review = Review::where([
            'id' => $id,
            'user_id' => Auth::user()->id
        ])->with('book')->first();

        return view('account.editReview', ['review' => $review]);
    }


    //this method will update the review
    public function updateReview($id, Request $request){
        $review = Review::findOrFail($id);
        $Validator = Validator::make($request->all(), [
            'review' => 'required|min:5',
            'rating' => 'required'
        ]);

        if($Validator->fails()){
            return redirect()->route('account.myReviews.editReview', $id)->withInput()->withErrors($Validator->errors());
        }

        $review->review = $request->review;
        $review->rating = $request->rating;
        $review->save();
        session()->flash('success', 'Review Updated Successfully');
        return redirect()->route('account.myReviews');
    }


    //this method will delete the review
    public function deleteReview(Request $request){
        $id = $request->id;

        $review = Review::find($id);
        if($review == null){
            return response()->json([
                'status' => false
            ]);
        }

        $review->delete();
        session()->flash('success', 'Review Deleted Successfully');
        return response()->json([
            'status' => true,
            'message' => 'Review Deleted Successfully',
        ]);
    }


    //this method will pop up the password form
    public function passwordForm(){
        return view('account.password');
    }


    public function changePassword(Request $request){
        $request->validate([
            'curr_password' => 'required',
            'password' => 'required|min:5|confirmed'
        ]);

        if(!Hash::check($request->curr_password, Auth::user()->password)){
            return back()->with('error', 'Your current password is incorrect');
        }

        auth()->user()->update([
            'password' => bcrypt($request->password)
        ]);

        return redirect()->route('account.profile')->with('success', 'Password changed successfully');
    }
}
