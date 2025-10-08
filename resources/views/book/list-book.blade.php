@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
       
             @if(session('add_info'))
            <div class="alert alert-success">
                {{ session('add_info') }}
            </div>
            @endif

             @if(session('del_info'))
            <div class="alert alert-danger">
                {{ session('del_info') }}
            </div>
            @endif

            @if(session('upd_info'))
            <div class="alert alert-warning">
                {{ session('upd_info') }}
            </div>
            @endif
       
        <div class="col-md-6 justify-content-center">
           <div class="card">
                    <div class="card-header">Add New Book</div>
                    <div class="card-body">
                        <form action="{{ url('/admin/book/add') }}" method="post" enctype="multipart/form-data">
                            @csrf 

                            <table class="table table-sm">

                                 <tr>
                                    <td>
                                        <label class="form-control">Book</label>
                                    </td>
                                    <td>
                                        <select name="category_id" id="category_id" class="form-select">
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}">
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
                                                <option value="{{ $author->id }}">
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
                                                <option value="{{ $publisher->id }}">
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
                                        <input type="text" name="name" class="form-control">
                                        @error('name')
                                            <div style="color: red;">{{ $message }}</div>
                                        @enderror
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
                                        <input type="number" name="price" class="form-control">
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
                                        <input type="number" name="qty" class="form-control">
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
                                        <input type="text" name="description" class="form-control">
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <label class="form-control">Status</label>
                                    </td>
                                    <td>
                                        <input type="text" name="status" class="form-control">
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <label class="form-control">Remark</label>
                                    </td>
                                    <td>
                                        <input type="text" name="remark" class="form-control">
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <input type="submit" value="Add" class="btn btn-primary btn-sm form-control">
                                    </td>                            
                                </tr>

                            </table>
                            
                        </form>
                    </div>
                </div>
        </div>

        <div class="col-md-12">
            <div class="card">
                    <div class="card-header">Product List</div>
                    <div class="card-body">
                        <table class="table table-hover table-sm">
                            <tr>
                                <th>ID</th>
                                <th>Category</th>
                                <th>Author</th>
                                <th>Publisher</th>
                                <th>Name</th>
                                <th>Photo</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Remark</th>
                                <th>Delete</th>
                                <th>Update</th>
                            </tr>                        
                            @foreach($books as $book)
                            <tr>                                
                                <td> {{ $book->id }}</td>
                                <td>{{ optional($book->category)->name ?? 'No Category' }}</td>
                                <td>{{ optional($book->author)->name ?? 'No Author' }}</td>
                                <td>{{ optional($book->publisher)->name ?? 'No Publisher' }}</td>

                                <td> {{ $book->name }}</td>
                                <td> 
                                    <img width="100px" height="80px" src="{{ asset("images/book/$book->photo") }}"> 
                                </td>
                                
                                <td> {{ $book->price }}</td>
                                <td> {{ $book->qty }}</td>
                                <td> {{ $book->description }}</td>
                                <td> {{ $book->status }}</td>
                                <td> {{ $book->remark }}</td>
                                <td> 
                                    <a class="btn btn-danger btn-sm" href="{{ url("/admin/book/del/{$book->id}") }}" >
                                        Delete
                                    </a>
                                </td>
                                <td> 
                                    <a class="btn btn-warning btn-sm" href="{{ url("/admin/book/upd/{$book->id}") }}" >
                                        Update
                                    </a>
                                </td>                            
                            </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
        </div>

    </div>
</div>
@endsection
