@extends('layout')
@section('Content')
 <!-- Begin Page Content -->
 <div class="container-fluid">



<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Modifier les informations d'un enseignant 
        <a href="{{url('admin/enseignant')}}" class="float-right btn btn-success btn-sm">Voir tous les enseignants disponibles</a>
        </h6>
    </div>
    <div class="card-body">
        @if(Session::has('succès'))
        <h5><p class="text-success">{{session('succès')}}</p></h5>
        @endif
        <div class="table-responsive">
            <form action="{{url('admin/enseignant/'.$data->id)}}" method="post">
                @csrf
                @method('put') 
             <table class="table table-bordered" > 
                <tr>
                    <th>Le nom</th>
                    <td> <input value="{{$data->nom}}" name="nom" type="text" class="form-control" required></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td> <input value="{{$data->email}}" name="email" type="email" class="form-control" required></td>
                </tr>            
                <tr>
                     <th>Mobile <span class="text-danger">*</span></th>
                     <td><input value="{{$data->mobile}}" name="mobile" type="text" class="form-control" required/></td>
                </tr>       
                <tr>
                    <th>Photo</th>
                    <td> <input  name="photo" type="file" class="form-control" >
                    <input type="hidden" name="prev_photo" value="{{$data->photo}}" />
                    <img width="100" src="{{asset('storage/imgs/'.$data->photo)}}" /></td>
                </tr>  
                <tr>
                    <td colspan="2">
                        <input name="role" type="hidden" value="enseignant"/>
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