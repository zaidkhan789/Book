<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\validator;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class AccountController extends Controller
{
    //this method show register page
    public function register() {
        return view('account.register');
    }

    //this method show register a user
    public function processregister(Request $req)
    {
        $data = $req->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed',
        ]);

        $user = User::create($data);

        if ($user) {
            return redirect()->route('account.login')->with('success', 'You have registered successfully');
        }else {
            return redirect()->route('account.register');
        }
    }

    public function login(){
        return view('account.login');
    }

    public function authenticate(Request $req)
    {
        $data = $req->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);


        if (!$data) {
            return redirect()->route('account.login');
        }


        if (Auth::attempt(['email' => $req->input('email'), 'password' => $req->input('password')])) {
            return redirect()->route('account.profile');
        } else {
            return redirect()->route('account.login')->with('error', 'Error: Email or password is incorrect');
        }


    }

    //profile page
    public function profile(){
        $user = User::find(Auth::user()->id);
        return view('account.profile',[
            'user' => $user
        ]);
    }

    //update user profile
    public function updateprofile(Request $request)
    {
        $rules = [
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email,' . Auth::user()->id.'id',

        ];

        if(!empty($request->image)) {
            $data['image'] = 'image';
        }

        $validator = validator::make($request->all(),$rules);

        if($validator->fails()){
            return redirect()->route('account.profile')->withInput()->withError($validator);
        }


        $user = User::find(Auth::user()->id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        if(!empty($request->image)) {

            File::delete(public_path('uploads/profile/'.$user->image));

            $image = $request->image;
            $ext = $image->getClientOriginalExtension();

            $imageName = time().'.'.$ext;
            $image->move(public_path('uploads/profile'),$imageName);

            $user->image = $imageName;
            $user->save();

            $manager = new ImageManager(Driver::class);
            $img = $manager->read(public_path('uploads/profile/'.$imageName));

            $img->cover(100, 100);
            $img->save(public_path('uploads/profile/'.$imageName));


        }

        return redirect()->route('account.profile')->with('success', 'Profile updated successfully');
    }


    public function logout(){
        Auth::logout();
        return redirect()->route('account.login');
    }


    public function myReviews(Request $request){
        $reviews = Review::with('book')->where('user_id',Auth::user()->id)
                            ->orderBy('created_at','DESC');

        if(!empty($request->keyword)){
            $reviews = $reviews->where('review','like','%'.$request->keyword.'%');
        }

        $reviews = $reviews->paginate(10);

        return view('account.myreview.my-reviews',compact('reviews'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function editreview(string $id)
    {
        $reviews = Review::where([
            'id' => $id,
            'user_id' => Auth::user()->id,
        ])->with('book')->first();

        return view('account.myreview.edit-review',compact(var_name: 'reviews'));
    }

    public function updatereview(Request $request, string $id)
    {
        $reviews = Review::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'review' => 'required',
            'rating' => 'required',
        ]);

        if( $validator->fails() ){
            return redirect()->route('account.myReviews.editreview',$id)->withInput()->withErrors($validator);
        }

        $reviews->review = $request->review;
        $reviews->rating = $request->rating;
        $reviews->save();

        session()->flash('success', 'Review updated successfully');

        return redirect()->route('account.myReviews');
    }


    public function deletereview(Request $request){
        $id = $request->id;
        $review = Review::find($id);

        if( $review == null){
            return response()->json([
                'status'=> false,
            ]);
        }

        $review->delete();

        session()->flash('success','Review deleted successfully');
        return response()->json([
            'status'=> true,
            'message' => 'Review deleted successfully',
        ]);
    }




}
