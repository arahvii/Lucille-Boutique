<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    private $request;
    public function __construct(Request $request)
    {
        $this->request = $request;
    }
    public function getUsers(){
        $users =User::all();
        return response()->json($user, 200);
    }
    public function index()
    {
        $users =User::all();
        return $this->successResponse($users);
    }
    public function add(Request $request){
        $rules = [
            'username' => 'required|max:20',
            'password' => 'required|max:20',
            'gender' => 'required|in:Male,Female',
        ];
        $this ->validate($request,$rules);
        $user = User::create($request->all());

        return $this ->successResponse($user,
        Response::HTTP_CREATED);
    }
}