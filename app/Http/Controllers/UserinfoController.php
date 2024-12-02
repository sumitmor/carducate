<?php

namespace App\Http\Controllers;

use App\Models\Userinfo;
use App\Models\User;
use Illuminate\Http\Request;

class UserinfoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userinfos = Userinfo::all();
        return $userinfos;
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
        $userinfo = Userinfo::find($id);
        return $userinfo;
    }

    public function showUser(string $id)
    {
        $userinfo = Userinfo::find($id);
        $user = User::find($id);
        return $user;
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
