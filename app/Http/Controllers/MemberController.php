<?php

namespace App\Http\Controllers;

class MemberController extends Controller
{
    public function index()
{
    $members = \App\Models\Member::orderBy('name')->get();

    return view('members.index', compact('members'));
}
}
