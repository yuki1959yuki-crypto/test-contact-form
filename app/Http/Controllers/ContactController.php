<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Category;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('contact.index', compact('categories'));
    }

    public function confirm(ContactRequest $request)
    {
        $inputs = $request->all();

        $inputs['tel'] = $request->tel_1 . $request->tel_2 . $request->tel_3;

        $category = Category::find($request->category_id);

        return view('contact.confirm', compact('inputs', 'category'));
    }

    public function store(ContactRequest $request)
    {
    
        if ($request->input('action') === 'back') {
            
            return redirect()->route('contact.index')->withInput();
        }

        if ($request->filled('tel')) {
            $tel = $request->input('tel');
        } else {
            $tel = $request->tel_1 . $request->tel_2 . $request->tel_3;
        }

        Contact::create([
            'category_id' => $request->category_id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'gender' => $request->gender,
            'email' => $request->email,
            'tel' => $tel,
            'address' => $request->address,
            'building' => $request->building,
            'detail' => $request->detail,
        ]);

        return redirect()->route('contact.thanks');
    }

    public function thanks()
    {
        return view('contact.thanks');
    }
}