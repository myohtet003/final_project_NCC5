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
                    <div class="card-header">Add New Publisher</div>
                    <div class="card-body">
                        <form action="{{ url('/admin/publisher/add') }}" method="post" enctype="multipart/form-data">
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
                                        <label class="form-control">Email</label>
                                    </td>
                                    <td>
                                        <input type="text" name="emial" class="form-control">
                                    </td>
                                </tr>

                                 <tr>
                                    <td>
                                        <label class="form-control">Phone</label>
                                    </td>
                                    <td>
                                        <input type="text" name="phone" class="form-control">
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <label class="form-control">Address</label>
                                    </td>
                                    <td>
                                        <input type="text" name="address" class="form-control">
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
                    <div class="card-header">Publisher List</div>
                    <div class="card-body">
                        <table class="table table-hover table-sm">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Address</th>
                                <th>Delete</th>
                                <th>Update</th>
                            </tr>                        
                            @foreach($publishers as $publisher)
                            <tr>                                
                                <td> {{ $publisher->id }}</td>
                                <td> {{ $publisher->name }}</td>
                                <td> {{ $publisher->email }}</td>
                                <td> {{ $publisher->phone }}</td>
                                <td> {{ $publisher->address }}</td>
                                <td> 
                                    <a class="btn btn-danger btn-sm" href="{{ url("/admin/publisher/del/{$publisher->id}") }}" >
                                        Delete
                                    </a>
                                </td>
                                <td> 
                                    <a class="btn btn-warning btn-sm" href="{{ url("/admin/publisher/upd/{$publisher->id}") }}" >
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
