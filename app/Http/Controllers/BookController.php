<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Category;

use App\Models\Author;

use App\Models\Publisher;

use App\Models\Book;

//use DB;

class BookController extends Controller
{

     public function listBook()
    {

        $books  = Book::all();
        $authors  = Author::all();
        $categories  = Category::all();
        $publishers  = Publisher::all();
        
        // $category       = Category::find(2);
        // $categories     = Category::where('id','>',3)->get();

        return view('book.list-book',compact('categories','authors','publishers','books'));

        // return view('category.list-category', ['categories' => $categories]);
    }


public function createBook(Request $request)
    {
        $validator = validator( request()->all(),
        [
            "category_id" => "required",         
            "author_id" => "required",         
            "publisher_id" => "required",         
            "name"        => "required",         
            "photo"        => "required",         
            "price"       => "required",
            "qty"       => "required",
        ]);

        if($validator->fails())
        {
            return back()->withErrors($validator)->withInput();
        }

        $book = new Book();

            $book->category_id     = $request->category_id;
            $book->author_id       = $request->author_id;
            $book->publisher_id    = $request->publisher_id;
            $book->name            = $request->name;
            $book->price           = $request->price;
            $book->qty             = $request->qty;
            $book->description     = $request->description;
            $book->status          = request()->status;
            $book->remark          = request()->remark;

            if($request->hasfile('photo'))
            {
                $file       = $request->file('photo');
                $name       = $file->getClientOriginalName();
                $extension  = $file->getClientOriginalExtension();               

                $file->move('images/book/',$name);

                $book->photo = $name;
            }
            else
            {
                $book->photo =' ';

            }

          
            
        $book->save();
        
        
        return back()->with('add_info','New Book added Successfully!');
        
    }


    public function deleteBook()
    {
        Book::find(request()->id)->delete();
        
        return redirect('/admin/book/list')->with('del_info','Book Deleted Successfully!');
    }

   public function updBook()
    {
        $categories = Category::all();
        $authors = Author::all();
        $publishers = Publisher::all();
        $book      = Book::find(request()->id);

        return view('book.upd-book',compact('categories','authors','publishers' , 'book'));
    }

  public function updateBook(Request $request)
    {
        $validator = validator( request()->all(),
        [
            "category_id"    => "required",         
            "author_id"    => "required",         
            "publisher_id"    => "required",         
            "name"           => "required",         
        ]);

        if($validator->fails())
        {
            return back()->withErrors($validator)->withInput();
        }

        
        $book = Book::find(request()->id);

            $book->category_id     = $request->category_id;
            $book->author_id        = $request->author_id;
            $book->publisher_id        = $request->publisher_id;
            $book->name            = $request->name;
            $book->price            = $request->price;
            $book->qty            = $request->qty;
            $book->description            = $request->description;
            $book->status          = request()->status;
            $book->remark          = request()->remark;

            if($request->hasfile('photo'))
            {
                $file       = $request->file('photo');
                $name       = $file->getClientOriginalName();
                $extension  = $file->getClientOriginalExtension();               

                $file->move('images/book/',$name);

                $book->photo1 = $name;
            }

           

        $book->save();

        return redirect('/admin/book/list')->with('upd_info','Product updated Successfully!');

    }


     

    
    public function index()
    {
        $books = Book::all();
        return view('book.index', compact('books'));
    }

    public function search(Request $request)
    {
        $search = $request->input('search');
        $books = Book::where('name', 'like', "%{$search}%")->get();
        return view('book.index', compact('books'));
    }


}