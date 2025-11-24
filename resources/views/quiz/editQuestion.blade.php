<!-- resources/views/quiz/editQuestion.blade.php -->

@extends('layout')

@section('Content')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Edit Question</h6>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="{{ url('admin/question/update/'.$question->id)  }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="title">Question</label>
                    <textarea class="form-control" id="title" name="title" required>{{ $question->title }}</textarea>
                </div>
                <div class="form-group">
                    <label for="score">Score</label>
                    <input type="number" class="form-control" id="score" name="score" value="{{ $question->score }}" required>
                </div>
                <div class="form-group">
                    <label for="answer">Answer</label>
                    <input type="text" class="form-control" id="answer" name="answer" value="{{ $question->answer }}" required>
                </div>

                @foreach ($question->options as $index => $option)
                <div class="form-group">
                    <label for="option{{ $index + 1 }}">Choix {{ $index + 1 }}</label>
                    <input type="text" class="form-control" id="option{{ $index + 1 }}" name="option{{ $index + 1 }}" value="{{ $option->option }}" required>
                </div>
                @endforeach

                <button type="submit" class="btn btn-primary">Update Question</button>
            </form>
        </div>
    </div>
</div>
@endsection
