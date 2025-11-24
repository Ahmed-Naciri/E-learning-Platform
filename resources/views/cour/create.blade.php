@extends('layout')
@section('Content')
 <!-- Begin Page Content -->
 <div class="container-fluid">



<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">AJOUTER UN COUR
        <a href="{{url('admin/cours')}}" class="float-right btn btn-success btn-sm">Voir tout les cours</a>
        </h6>
    </div>
    <div class="card-body">
        @if(Session::has('succès'))
        <p class="text-success"><h5>{{session('succès')}}</h5></p>
        @endif
        <div class="table-responsive">
            <form  method="post"  action="{{url('admin/cours')}}" enctype="multipart/form-data">
                @csrf
             <table class="table table-bordered" > 
                <tr>
                    <th>Sélectionner une formation</th>
                    <td> 
                        <select name="rt_id" class="form-control">
                            <option value="0"> ****select****</option>
                            @foreach($formation as $rt)
                            @if($rt->status == 1)
                            <option value="{{$rt->id}}">{{$rt->title}}</option>
                            @endif
                            @endforeach
                        </select>
                    </td>
                </tr>
                <tr>
                        <th>Le titre</th>
                            <td><input name="title" type="text" class="form-control" required/></td>
                        </tr>
                <tr>
                <tr>
                        <th>Le détail</th>
                            <td><input name="detail" type="text" class="form-control" required/></td>
                        </tr>
                <tr>
                <tr>
                    <th>Video</th>
                    <td><input type="file" name="video"></td>
                </tr>
                <tr>
                   
                    <td colspan="2">
                        <input type="submit" value="submit" class="btn btn-primary">
                   </td>
                </tr>
             </table>
            </form>
        </div>
    </div>
</div>

</div>
<!-- /.container-fluid -->

@endsection