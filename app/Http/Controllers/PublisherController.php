<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Publisher;

class PublisherController extends Controller
{
    public function listPublisher()
    {
        $publishers  = Publisher::all();
        
        // $category       = Category::find(2);
        // $categories     = Category::where('id','>',3)->get();

        return view('publisher.list-publisher',compact('publishers'));

        // return view('category.list-category', ['categories' => $categories]);
    }

    public function createPublisher(Request $request)
    {
        $validator = validator( request()->all(),
        [
            "name"        => "required", 
            "email"        => "required",         
        
        ]);

        if($validator->fails())
        {
            return back()->withErrors($validator)->withInput();
        }

        $publisher = new Publisher();

            $publisher->name   = $request->name;
            $publisher->email   = $request->emial;
            $publisher->phone   = $request->phone;
            $publisher->address   = $request->address;
            
       

        $publisher->save();
        
        
        return back()->with('add_info','New Publisher added Successfully!');
    }

    public function deletePublisher()
    {
        Publisher::find(request()->id)->delete();
        return redirect('admin/publisher/list')->with('del_info','Publisher Deleted Successfully!');
    }

    public function updPublisher()
    {
        $publisher = Publisher::find(request()->id);

        return view('publisher.upd-publisher',compact('publisher'));
    }

     public function updatePublisher(Request $request)
    {
        $validator = validator( request()->all(),
        [
            "name"        => "required", 
            "email"        => "required",         
        
        ]);

        if($validator->fails())
        {
            return back()->withErrors($validator)->withInput();
        }

        
        $publisher = Publisher::find(request()->id);

            $publisher->name   = $request->name;
            $publisher->email   = $request->email;
            $publisher->phone   = $request->phone;
            $publisher->address   = $request->address;
            


        $publisher->save();

        return redirect('/admin/publisher/list')->with('upd_info','Publisher updated Successfully!');

    }
}
