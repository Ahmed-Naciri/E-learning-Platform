@extends('layout')
@section('Content')
 <!-- Begin Page Content -->
 <div class="container-fluid">



<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">MODIFIER UN COUR
        <a href="{{url('admin/cours')}}" class="float-right btn btn-success btn-sm">Voir touts les cours</a>
        </h6>
    </div>
    <div class="card-body">
        @if(Session::has('succès'))
        <h5><p class="text-success">{{session('succès')}}</p></h5>
        @endif
        <div class="table-responsive">
            <form action="{{url('admin/cours/'.$data->id)}}" method="post" enctype="multipart/form-data">
                @csrf
                @method('put')    <!-- pour update methode-->
                <table class="table table-bordered">
                        <tr>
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
                        <tr>
                            <th>Title</th>
                                <td><input value="{{$data->title}}" name="title" type="text" class="form-control" /></td>
                        </tr>
                        <tr>
                            <th>Detail</th>
                                <td><input value="{{$data->detail}}" name="detail" type="text" class="form-control" /></td>
                        </tr>
                        <th>Video</th>
                           <td> <input  name="video" type="file" class="form-control" >
                              <input type="hidden" name="prev_video" value="{{$data->video}}" />
                                <video controls width="300">
                                   <source  width="" src="{{asset('storage/videos/'.$data->video)}}" type="video/mp4" />
                                </video>
                           </td>
                        <tr>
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