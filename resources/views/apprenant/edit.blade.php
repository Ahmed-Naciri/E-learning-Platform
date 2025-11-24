@extends('layout')
@section('Content')
<!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Modifier les informations d'un apprenant 
                                <a href="{{url('admin/apprenant')}}" class="float-right btn btn-success btn-sm">Voir tous les apprenants disponibles</a>
                            </h6>
                        </div>
                        <div class="card-body">

                            @if(Session::has('succès'))
                            <h5><p class="text-success">{{session('succès')}}</p></h5>
                            @endif
                            <div class="table-responsive">
                                <form method="post" enctype="multipart/form-data" action="{{url('admin/apprenant/'.$data->id)}}">
                                    @csrf
                                    @method('put') <!-- send id and request-->
                                    <table class="table table-bordered" > 
                                        <tr>
                                            <th>Le nom <span class="text-danger">*</span></th>
                                            <td><input value="{{$data->nom}}" name="nom" type="text" class="form-control" /></td>
                                        </tr>
                                        <tr>
                                            <th>Email <span class="text-danger">*</span></th>
                                            <td><input value="{{$data->email}}" name="email" type="email" class="form-control" /></td>
                                        </tr>
                                        <tr>
                                            <th>Mobile <span class="text-danger">*</span></th>
                                            <td><input value="{{$data->mobile}}" name="mobile" type="text" class="form-control" /></td>
                                        </tr>
                                <!--    <tr>
                                          <th>Sélectionner une formation</th>
                                            <td>
                                               <select name="rt_id" class="form-control">
                                                    <option value="0">--- Select ---</option>
                                                      @foreach($formations as $rt)
                                                       <option @if($data->formation_id == $rt->id) selected @endif value="{{$rt->id}}">{{$rt->title}}</option>
                                                      @endforeach
                                                </select>
                                            </td>
                                        </tr>
                                -->    
                                        <tr>
                                            <td colspan="2">
                                                <input type="submit" value="Modifier" class="btn btn-primary" />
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