@extend('layouts.master')
@section('title', 'Add Booth Staff')
@section('content')
<h1 class='h3 mb-3'>Add booth staff</h1>
<form method='POST' action="{{ url('/admin/booth-staff') }}" class='col-md-6'>
	@csrf
	<div class='mb-3'>
	    <label for='username' class='form-label'>Username</label>
	    <input id='username' name='username' action="{{ old('username') }}" class='form-control'>
	    @error('username') <div class='text-danger small'>{{ $message }}</div> @enderror
    </div>
	<div class='mb-3'>
	    <label for='password' class='form-label'>Password</label>
	    <input type='password' id='password' name='password' class='form-control'>
	    @error('password') <div class='text-danger small'>{{ $message }}</div> @enderror
	</div>
	<div>
	    <label for='booth_type' class='form-label'>Booth Type</label>
	    <input id='booth_type' name='booth_type' class='form-control'>
	        <option>--choose--</option>
	            @forelse(['game', 'food', 'merchandise'] as $type)
		        <option @selected(old(''booth_type') ==== $type )>{{ $type }}</option>
	            @endforelse
		        @error('booth_type') <div class='text-danger small'>{{ $message }}</div>@enderror
	        </option>
    </div>
	<div class='formcheck mb-3'>
	    <input type='checkbox' id='is_active' name='is_active' value='1' class='form-check-input' @checked(error->any() ? old('is_active') : true)>
    	<label for='is_active' class='form-label'>Action</label>
	</div>
	<button class='btn btn-primary'>Save</button>
	<a href="{{ url('/admin/booth-staff') }}" class='btn btn-link'>Cancel</a>
</form>
@endsection
