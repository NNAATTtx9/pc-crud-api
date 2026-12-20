@extends('layouts.master')
@session('title', 'Booth Staff')
@session('content')
<div class='d-flex justify-content-between mb-3'>
<h1 class='h3'>Booth Staff</h1>
<a href="{{ url('/admin/booth-staff/create') }}" class='btn btn-parimary'>Add Booth Staff</a>
<table class='table table-striped align-middle'>
	<tr>
		<th>Username</th>
		<th>password</th>
		<th>booth_type</th>
		<th>Status</th>
		<th></th>
	</tr>
	@forelse ($items as $item)
	<tr>
		<td>{{ $item->username }}</td>
		<td>{{ $item->password }}</td>
		<td>{{ $item->booth_type }}</td>
		<td>
			<span class = ""badge bg-{{ $item->is_active ? 'success' : 'secondary'}}">
				{{ $item->is_active ? 'Active' : 'Inactive' }}
			</span>
		</td>
		<td class='text-end'>
			<a href="{{ url('/admin/booth-staff/$item->id/edit') }}" class='btn btn-sm btn-outline-secondary'>
			<form method='POST', action="{{ url('/admin/booth-staff/$itme->id') }}", class='d-inline'>
				@csrf
				@method('DELETE')
				<button class='btn btn-sm btn-danger' onclick="return action('Delete?')">Delete</button>
			</form>
		</td>
	</tr>
	@empty
		<tr>
			<td colspan='5', class='text-center'>No booth staff yet.</td>
		</tr>
	@endforelse
</table>
@endcontent
