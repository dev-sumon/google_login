<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }


    public function image()
    {
        return view('imageUpload');
    }


    public function uploadImage(Request $request){
        $image = $request->file('image');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $path = public_path('images/'. $imageName);
        $image->move(public_path('images'), $imageName);

        return response()->download($path);
    }



    // public function uploadImage(Request $request)
    // {
    //     // $image = $request->file('image');
    //     // $imageName = time() . '_' . $image->getClientOriginalName();
    //     // $image->move(public_path('images'), $imageName);
    //     // return redirect()->route('');




    //     $image = $request->file('image');
    //     $imageName = time() . '_' . $image->getClientOriginalName();
    //     $image->move(public_path('images'), $imageName);
    //     return redirect()->route('');
    // }

    public function demo(Request $request){
        return false;
    }

    public function makeArray(Request $request){
        $city =['Dhaka', 'Rangpur', 'Lalmonirhat'];

        $student = array(['name'=>'sumon', 'age'=>'24', 'address'=>'Rangpur', ['name'=>'sumon', 'age'=>'24', 'address'=>'Rangpur']],
        ['name'=>'sumon', 'age'=>'24', 'address'=>'Rangpur']);

        return $student;
    }

}
