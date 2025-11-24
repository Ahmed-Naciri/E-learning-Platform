<!-- resources/views/quiz/edit.blade.php -->

@extends('layout')

@section('Content')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Edit Quiz</h6>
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
            <form method="POST" action="{{ url('admin/quiz/update/'.$quiz->id) }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ $quiz->title }}" required>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea class="form-control" id="description" name="description" required>{{ $quiz->description }}</textarea>
                </div>
                <div class="form-group">
                    <label for="QPicture">Image</label>
                    <input type="file" class="form-control" id="QPicture" name="QPicture">
                    @if ($quiz->QPicture)
                        <img src="{{asset('storage/imgs/'.$quiz->QPicture)}}" alt="Quiz Image" class="img-thumbnail mt-2" width="150">
                        
                    @endif
                </div>
                <div class="form-group">
                    <label for="formation_id">Formation</label>
                    <select class="form-control" id="formation_id" name="formation_id" required>
                        @foreach ($formations as $formation)
                            <option value="{{ $formation->id }}" {{ $quiz->formation_id == $formation->id ? 'selected' : '' }}>{{ $formation->title }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Update Quiz</button>
            </form>
        </div>
    </div>
</div>
@endsection
