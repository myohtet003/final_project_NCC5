@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
       

       
        <div class="col-md-4">
           <div class="card">
                    <div class="card-header">Edit Book</div>
                    <div class="card-body">
                    <form action="{{ url("/admin/book/upd/$book->id") }}" method="post" enctype="multipart/form-data">                            @csrf 

                            <table class="table table-sm">

                                 <tr>
                                    <td>
                                        <label class="form-control">Category</label>
                                    </td>
                                    <td>
                                        <select name="category_id" id="category_id" class="form-select">
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}"
                                                     @if($category->id == $book->category_id) selected @endif>
                                                    {{ $category->name }}
                                                </option>    
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>

                                  <tr>
                                    <td>
                                        <label class="form-control">Author</label>
                                    </td>
                                    <td>
                                        <select name="author_id" id="author_id" class="form-select">
                                            @foreach($authors as $author)
                                                <option value="{{ $author->id }}"
                                                     @if($author->id == $author->author_id) selected @endif>
                                                    {{ $author->name }}
                                                </option>    
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <label class="form-control">Publisher</label>
                                    </td>
                                    <td>
                                        <select name="publisher_id" id="publisher_id" class="form-select">
                                            @foreach($publishers as $publisher)
                                                <option value="{{ $publisher->id }}"
                                                     @if($publisher->id == $publisher->publisher_id) selected @endif>
                                                    {{ $publisher->name }}
                                                </option>    
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <label class="form-control">Name</label>
                                    </td>
                                    <td>
                                        <input type="text" name="name" class="form-control" value="{{ $book->name}}">
                                        @error('name')
                                            <div style="color: red;">{{ $message }}</div>
                                        @enderror
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <label class="form-control">Old Photo</label>
                                    </td>
                                    <td> 
                                        <img src="{{ asset("images/book/$book->photo") }} " width='50' height='50'> 
                                    </td>
                                </tr>

                                
                                 <tr>
                                    <td>
                                        <label class="form-control">Photo</label>
                                    </td>
                                    <td>
                                        <input type="file" name="photo" class="form-control">
                                        @error('photo')
                                            <div style="color: red;">{{ $message }}</div>
                                        @enderror
                                    </td>
                                </tr>

                                 <tr>
                                    <td>
                                        <label class="form-control">Price</label>
                                    </td>
                                    <td>
                                        <input type="number" name="price" class="form-control" value="{{ $book->price}}">
                                        @error('price')
                                            <div style="color: red;">{{ $message }}</div>
                                        @enderror
                                    </td>
                                </tr>

                                 <tr>
                                    <td>
                                        <label class="form-control">Qty</label>
                                    </td>
                                    <td>
                                        <input type="number" name="qty" class="form-control" value="{{ $book->qty}}">
                                        @error('qty')
                                            <div style="color: red;">{{ $message }}</div>
                                        @enderror
                                    </td>
                                </tr>

                                 <tr>
                                    <td>
                                        <label class="form-control">Description</label>
                                    </td>
                                    <td>
                                        <input type="text" name="description" class="form-control" value="{{ $book->description}}">
                                        @error('description')
                                            <div style="color: red;">{{ $message }}</div>
                                        @enderror
                                    </td>
                                </tr>




                                <tr>
                                    <td>
                                        <label class="form-control">Status</label>
                                    </td>
                                    <td>
                                        <input type="text" name="status" class="form-control" value="{{ $book->status}}">
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <label class="form-control">Remark</label>
                                    </td>
                                    <td>
                                        <input type="text" name="remark" class="form-control" value="{{ $book->remark}}">
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <div class="d-flex gap-2">
                                            <input type="submit" value="Update" class="btn btn-primary btn-sm col-md-4">
                                            <a href="{{ url('/admin/book/list') }}" class="btn btn-secondary btn-sm col-md-4">
                                                Back
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                             </table>
                            
                        </form>
                    </div>
                </div>
        </div>

        

    </div>
</div>
@endsection
