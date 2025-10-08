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
       
        <div class="col-md-4">
           <div class="card">
                    <div class="card-header">Add New Author</div>
                    <div class="card-body">
                        <form action="{{ url('/admin/author/add') }}" method="post" enctype="multipart/form-data">
                            @csrf 

                            <table class="table table-sm">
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
                                        <input type="submit" value="Add" class="btn btn-primary btn-sm form-control">
                                    </td>                            
                                </tr>

                            </table>
                            
                        </form>
                    </div>
                </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                    <div class="card-header">Author List</div>
                    <div class="card-body">
                        <table class="table table-hover table-sm">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Delete</th>
                                <th>Update</th>
                            </tr>                        
                            @foreach($authors as $author)
                            <tr>                                
                                <td> {{ $author->id }}</td>
                                <td> {{ $author->name }}</td>
                                <td> 
                                    <a class="btn btn-danger btn-sm" href="{{ url("/admin/author/del/{$author->id}") }}" >
                                        Delete
                                    </a>
                                </td>
                                <td> 
                                    <a class="btn btn-warning btn-sm" href="{{ url("/admin/author/upd/{$author->id}") }}" >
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
