@extends('frontlayout')
@section('Content')
<div class="container my-4">
	<h3 class="mb-3">Register</h3>
	@if(Session::has('success'))
	<p class="text-success">{{session('success')}}</p>
	@endif
	<form method="post" action="{{url('admin/apprenant')}}">
		@csrf
		<table class="table table-bordered">
			<tr>
				<th>Full Name<span class="text-danger">*</span></th>
				<td><input required type="text" class="form-control" name="nom"></td>
			</tr>
			<tr>
				<th>Email<span class="text-danger">*</span></th>
				<td><input required type="email" class="form-control" name="email"></td>
			</tr>
			<tr>
				<th>Password<span class="text-danger">*</span></th>
				<td><input required type="password" class="form-control" name="password"></td>
			</tr>
			<tr>
				<th>Mobile<span class="text-danger">*</span></th>
				<td><input required type="number" class="form-control" name="mobile"></td>
			</tr>
			
			<tr>
				<input type="hidden" name="ref" value="front" />
				<td colspan="2"><input type="submit" class="btn btn-primary" /></td>
			</tr>
		</table>
	</form>
    <br><br> <br><br>  <br><br> <br><br> <br><br> <br><br>
</div>
@endsection