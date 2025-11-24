<!-- resources/views/quiz/display.blade.php -->

@extends('layout')

@section('Content')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Quiz: {{ $quiz->title }}</h6>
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
                            <th>Question</th>
                            <th>Score</th>
                            <th>Answer</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($questions as $question)
                       
                             
                              
                        <tr>
                        @if($question->quiz_id == $quiz->id)  
                            <td>{{ $question->title }}</td>
                            <td>{{ $question->score }}</td>
                            <td>{{ $question->answer }}</td>
                        
                       
                            <td>
                                <a href="{{ url('admin/question/edit/'.$question->id) }}" class="btn btn-info btn-sm">Edit</a>
                                <form action="{{ url('admin/question/delete/'.$question->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                            @endif
                        </tr>
                        
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
