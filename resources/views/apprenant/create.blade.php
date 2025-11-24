@extends('layout')
@section('Content')
<!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Ajouter un nouvel apprenant
                                <a href="{{url('admin/apprenant')}}" class="float-right btn btn-success btn-sm">Voir tous les apprenants disponibles</a>
                            </h6>
                        </div>
                        <div class="card-body">

                            @if(Session::has('succès'))
                            <p class="text-success">{{session('succès')}}</p>
                            @endif
                            <div class="table-responsive">
                                <form method="post" enctype="multipart/form-data" action="{{url('admin/apprenant')}}">
                                    @csrf
                                    <table class="table table-bordered" >
                                        <tr>
                                            <th>NOM<span class="text-danger">*</span></th>
                                            <td><input name="nom" type="text" class="form-control" required/></td>
                                        </tr>
                                        <tr>
                                            <th>Email <span class="text-danger">*</span></th>
                                            <td><input name="email" type="email" class="form-control" required/></td>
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
                                            <td colspan="2">
                                                <input type="submit" value="créer"class="btn btn-primary" />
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