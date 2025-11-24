@extends('layout')
@section('Content')
 <!-- Begin Page Content -->
 <div class="container-fluid">



<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">LES FORMATIONS
        @if(!Session::has('admin'))
        <a href="{{url('/admin/formations/create')}}" class="float-right btn btn-success btn-sm">Ajouter une nouvelle formation</a>
        @endif
        </h6>
        
    </div>
    <div class="card-body">
        @if(Session::has('succès'))
          <h5><p class="text-success">{{session('succès')}}</p></h5>
        @endif
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>#Id</th>
                        <th>Title</th>
                        <th>Photo</th>
                        <th>action</th>
                    </tr>
                </thead>
                <tfoot>
                <tr>
                        <th>#Id</th>
                        <th>Title</th>
                        <th>Photo</th>
                        <th>action</th>
                  </tr>
                </tfoot>
                <tbody>
                 @if($data)
                    @foreach($data as $d)  
                    @if($d->status == 1)

                      <tr> 
                            <td>{{$d->id}}</td> 
                            <td>{{$d->title}}</td>
                            <td><img width="200" src="{{asset('storage/imgs/'.$d->photo)}}" /></td>
                            <td>
                                   
                                  <a href="{{url('admin/formations/'.$d->id)}}" class="btn btn-info btn-sm"> <i class="fa fa-eye">Détail</i></a>
                                  @if(!Session::has('admin'))
                                  <a href="{{url('admin/formations/'.$d->id).'/edit'}}" class="btn btn-primary btn-sm"> <i class="fa fa-edit">Modifier</i></a>
                                  @endif
                                  <a onclick="return confirm('Are you sure to delte this data')" href="{{url('admin/formations/'.$d->id).'/delete'}}" class="btn btn-danger btn-sm"> <i class="fa fa-trash">Supprimer</i></a>
                            </td>
                      </tr> 
                    @endif
                    @endforeach
                 @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

</div>
<!-- /.container-fluid -->

@section('scripts')
<!-- Custom styles for this page -->
<link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">


<!-- Page level plugins -->
 <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
<script src="js/demo/datatables-demo.js"></script>
@endsection

@endsection