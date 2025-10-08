<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Author;

class AuthorController extends Controller
{
    public function listAuthor()
    {
        $authors  = Author::all();
        
        // $category       = Category::find(2);
        // $categories     = Category::where('id','>',3)->get();

        return view('author.list-author',compact('authors'));

        // return view('category.list-category', ['categories' => $categories]);
    }

    public function createAuthor(Request $request)
    {
        $validator = validator( request()->all(),
        [
            "name"        => "required",         
        ]);

        if($validator->fails())
        {
            return back()->withErrors($validator)->withInput();
        }

        $author = new Author();

            $author->name   = $request->name;
       

        $author->save();
        
        
        return back()->with('add_info','New Author added Successfully!');
    }

    public function deleteAuthor()
    {
        Author::find(request()->id)->delete();
        return redirect('admin/author/list')->with('del_info','Author Deleted Successfully!');
    }

    public function updAuthor()
    {
        $author = Author::find(request()->id);

        return view('author.upd-author',compact('author'));
    }

     public function updateAuthor(Request $request)
    {
        $validator = validator( request()->all(),
        [
            "name"        => "required",         
        ]);

        if($validator->fails())
        {
            return back()->withErrors($validator)->withInput();
        }

        
        $author = Author::find(request()->id);

            $author->name   = request()->name;
            


        $author->save();

        return redirect('/admin/author/list')->with('upd_info','Author updated Successfully!');

    }

}
