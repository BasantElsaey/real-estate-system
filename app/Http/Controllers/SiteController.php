<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SiteController extends Controller
{
    public function contact (Request $request) {
        $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email',
            'phone'=> 'required|string|max:20',
            'subject'=>'required|string',
            'message'=>'required|string',
        ]);
        Contact::create($request->all());
        return response()->json(['message' => 'Your message has been sent successfully.'], 200);
    }
}

