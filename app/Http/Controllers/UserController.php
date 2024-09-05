<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Factory;

class UserController extends Controller
{
    /**
     * Connection to firebase database
     */
    public function connect()
    {
        // $credentialsPath = '/home/hur/Development/Laravel/laravel-firebase-app/storage/firebase.json';
        // $databaseUri = 'https://nsol-bpo-erp-default-rtdb.firebaseio.com/';

        // $firebase = (new Factory)
        //             ->withServiceAccount($credentialsPath)
        //             ->withDatabaseUri($databaseUri);

        $firebase = (new Factory)
                    ->withServiceAccount(base_path(env('FIREBASE_CREDENTIALS')))
                    ->withDatabaseUri(env("FIREBASE_DATABASE_URL"));
        // dd($firebase);
        return $firebase->createDatabase();
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = $this->connect()->getReference('users')->getSnapshot()->getValue();
        return view('user-list')->with([
            'users' => $users
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user-form')->with([
            'id' => null
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->connect()->getReference('users')->push($request->except(['_token']));
        return redirect()->route('users.index');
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
    public function edit($id)
    {
        $user = $this->connect()->getReference('users')->getChild($id)->getValue();

        return view('user-form')->with([
            'user' => $user,
            'id' => $id
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($id, Request $request)
    {
        $this->connect()->getReference('users/' . $id)->update($request->except(['_token', '_method']));
        return redirect()->route('users.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $this->connect()->getReference('users/' . $id)->remove();
        return back();
    }
}
