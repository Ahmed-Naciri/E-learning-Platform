@extends('layout')
@section('Content')
 <!-- Begin Page Content -->
 <div class="container-fluid">



<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">le detail de COUR
        <a href="{{url('admin/cours')}}" class="float-right btn btn-success btn-sm">Voir tout les cours</a>
        </h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
             <table class="table table-bordered" > 
                <tr>
                    <th>Title</th>
                    <td>{{$data->title}}</td>
                </tr>
                <tr>
                    <th>Formation</th>
                    @foreach($formation as $rt)
                    @if($data->formation_id == $rt->id)  
                    <td>{{ $rt->title}}</td>
                    @endif
                    @endforeach
                </tr>
                <tr>
                    <th>Le détail</th>
                    <td>{{$data->detail}}</td>
                </tr>
             </table>
        </div>
    </div>
</div>

</div>
<!-- /.container-fluid -->



@endsection