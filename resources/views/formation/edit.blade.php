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
        <h5><p class="text-success">{{session('succès')}}</p></h5>
        @endif
        <div class="table-responsive">
            <form action="{{url('admin/formations/'.$data->id)}}" method="post" enctype="multipart/form-data" >
                @csrf
                @method('put')    <!-- pour update methode-->
                <table class="table table-bordered">
                        <tr>
                            <th>Sélectionner un enseignant</th>
                             <td>
                                 <select name="rt_id" class="form-control">
                                      <option value="0">--- Select ---</option>
                                        @foreach($enseignants as $rt)
                                         <option @if($data->enseignant_id == $rt->id) selected @endif value="{{$rt->id}}">{{$rt->nom}}</option>
                                        @endforeach
                                  </select>
                              </td>
                        </tr>
                        <tr>
                            <th>Title</th>
                                <td><input value="{{$data->title}}" name="title" type="text" class="form-control" /></td>
                        </tr>
                        <tr>
                            <th>Detail</th>
                                <td><input value="{{$data->detail}}" name="detail" type="text" class="form-control" /></td>
                        </tr>
                        <tr>
                           <th>Photo</th>
                           <td> <input  name="photo" type="file" class="form-control" required>
                           <input type="hidden" name="prev_photo" value="{{$data->photo}}" />
                           <img width="100" src="{{asset('storage/imgs/'.$data->photo)}}" /></td>
                        </tr>  
                        <tr>
                            <td colspan="2">
                                <input type="submit" class="btn btn-primary" />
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