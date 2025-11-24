@extends('layout')
@section('Content')
 <!-- Begin Page Content -->
 <div class="container-fluid">



<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">AJOUTER UNE FORMATION
        <a href="{{url('admin/formations')}}" class="float-right btn btn-success btn-sm">Voir toutes les formations</a>
        </h6>
    </div>
    <div class="card-body">
        @if(Session::has('succès'))
        <p class="text-success"><h5>{{session('succès')}}</h5></p>
        @endif
        <div class="table-responsive">
            <form method="post"  action="{{url('admin/formations')}}" enctype="multipart/form-data" >
                @csrf
             <table class="table table-bordered" > 
                <tr>
                    <th>Sélectionner un enseignant</th>
                    <td> 
                        <select name="rt_id" class="form-control">
                            <option value="0"> ****select****</option>
                            @foreach($enseignant as $rt)
                            <option value="{{$rt->id}}">{{$rt->nom}}</option>
                            @endforeach
                        </select>
                    </td>
                </tr>
                <tr>
                        <th>Le titre</th>
                        <td><input name="title" type="text" class="form-control" required/></td>
                </tr>
                
                <tr>
                        <th>Le détail</th>
                        <td><input name="detail" type="text" class="form-control" required/></td>
                </tr>
                
                
                <tr>
                    <th>Photo</th>
                    <td><input type="file" name="photo"  /></td>
                    
                </tr>
                
                
                <tr>
                    <td colspan="2">
                        <input name="status" type="hidden" value="0"/>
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