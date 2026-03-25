@if($errors->any())
<ul class="list-group">
	@foreach($errors->all() as $error)
		<li class="list-group-item text-danger">{{ $error }}
			<button type="button" class="close " aria-label="Close">
			  <span aria-hidden="true">&times;</span>
			</button>
		</li>
	@endforeach
</ul>
@endif