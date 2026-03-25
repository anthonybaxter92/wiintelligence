
<div class="horizontal-scroll">
<h1>Formulario Nueva Auditoria</h1>
@include('partials.validation-errors')
<form method="POST" action="{{ route('projects5s.guardarAuditoria') }}">
	@csrf
	<div class="form-row">
		<div class="col-md-12">
			<label for="validateTitle">Titulo</label>
			<input type="text" class="form-control" name="titulo" placeholder="Titulo" value="">
		</div>
	</div>
	<div class="form-group">
		<br>
	   	<button class="btn btn-primary" type="submit">Grabar</button>
	   	<a class="btn btn-danger" href="{{route('projects5s.lista')}}">Cancelar</a>
	</div>
</form>
</div>