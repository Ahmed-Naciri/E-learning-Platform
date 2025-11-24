<!-- resources/views/quiz/displayQuiz.blade.php -->

@extends('layout')

@section('Content')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">List of Quizzes</h6>
            <a href="{{ url('admin/quiz/create') }}" class="float-right btn btn-success btn-sm">Ajouter un Quiz</a>
        </div>
        <div class="card-body">
            @if(Session::has('success'))
                <p class="text-success"><h5>{{ session('success') }}</h5></p>
            @endif
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Formation</th>
                            <th>Photo</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach($quiz as $q)
                        <tr>
                            <td>{{ $q->title }}</td>
                            <td>{{ $q->description }}</td>
                            
                            @foreach($formations as $rt)
                              @if($q->formation_id == $rt->id)  
                              <td>{{ $rt->title}}</td>
                              @endif
                            @endforeach
                            <td><img width="200" src="{{asset('storage/imgs/'.$q->QPicture)}}"/></td>
                            <td>
                                <a href="{{ url('admin/quiz/edit/'.$q->id) }}" class="btn btn-info btn-sm">Edit</a>
                                <form action="{{ url('admin/quiz/delete/'.$q->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                                <a href="{{url('admin/question/index/'. $q->id) }}" class="btn btn-primary btn-sm">Details</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
