@extends('layout')
@section('Content')
 <!-- Begin Page Content -->
 <div class="container-fluid">



<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">AJOUTER UNE NOUVELLE FORMATION
        <a href="{{url('admin/formations')}}" class="float-right btn btn-success btn-sm">Voir toutes les formations</a>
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
                    <th>L'enseignant</th>
                    @foreach($enseignant as $rt)
                    @if($data->enseignant_id == $rt->id)  
                    <td>{{ $rt->nom}}</td>
                    @endif
                    @endforeach
                </tr>
                <tr>
                    <th>Son email</th>
                    @foreach($enseignant as $rt)
                    @if($data->enseignant_id == $rt->id)  
                    <td>{{ $rt->email}}</td>
                    @endif
                    @endforeach
                </tr>
             </table>
        </div>
    </div>
</div>

</div>
<!-- /.container-fluid -->



@endsection