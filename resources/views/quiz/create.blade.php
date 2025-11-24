@extends('layout')

@section('Content')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">AJOUTER UN QUIZ
            <a href="{{url('admin/quiz/index')}}" class="float-right btn btn-success btn-sm">Voir toutes les quizs</a>
            </h6>
        </div>
        <div class="card-body">
            @if(Session::has('success'))
                <p class="text-success"><h5>{{ session('success') }}</h5></p>
            @endif
            <div class="table-responsive">
                <form method="post" action="{{ url('createQuiz') }}" enctype="multipart/form-data">
                    @csrf
                    <table class="table table-bordered">
                        <tr>
                            <th>Sélectionner une formation</th>
                            <td>
                                <select name="formation_id" class="form-control" required>
                                    <option value="">****select****</option>
                                    @foreach($formations as $form)
                                        <option value="{{ $form->id }}">{{ $form->title }}</option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th>Le titre de quiz</th>
                            <td><input name="title" type="text" class="form-control" required/></td>
                        </tr>
                        <tr>
                            <th>Le détail</th>
                            <td><input name="description" type="text" class="form-control" required/></td>
                        </tr>
                        <tr>
                            <th>Photo</th>
                            <td><input type="file" name="QPicture" class="form-control"/></td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <input type="submit" value="Submit" class="btn btn-primary">
                            </td>
                        </tr>
                    </table>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
