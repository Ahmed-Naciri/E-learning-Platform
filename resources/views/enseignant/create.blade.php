@extends('layout')
@section('Content')
 <!-- Begin Page Content -->
 <div class="container-fluid">



<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Ajouter un nouvel enseignant
        <a href="{{url('admin/enseignant')}}" class="float-right btn btn-success btn-sm">Voir tous les enseignants disponibles</a>
        </h6>
    </div>
    <div class="card-body">
        @if(Session::has('succès'))
        <h5><p class="text-success">{{session('succès')}}</p></h5>
        @endif
        <div class="table-responsive">
            <form enctype="multipart/form-data" action="{{url('admin/enseignant')}}" method="post">
                @csrf
             <table class="table table-bordered" > 
                <tr>
                    <th>Le nom <span class="text-danger">*</span></th>
                    <td> <input name="nom" type="text" class="form-control" required></td>
                </tr>

                <tr>
                    <th>Email <span class="text-danger">*</span></th>
                    <td> <input name="email" type="email" class="form-control" required></td>
                </tr>
                <tr>
                    <th>Password <span class="text-danger">*</span></th>
                    <td><input name="password" type="password" class="form-control" required /></td>
                </tr>
                <tr>
                     <th>Mobile <span class="text-danger">*</span></th>
                     <td><input name="mobile" type="text" class="form-control" required/></td>
                </tr>
                <tr>
                    <th>Photo</th>
                    <td><input name="photo" type="file" /></td>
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