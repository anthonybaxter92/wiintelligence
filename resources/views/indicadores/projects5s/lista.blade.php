
<input type="hidden" id="hdf_codAudit">
<div class="container-fluid">
<hr>
<h1>Lista de Auditorias</h1>
<div class="row">
  <div class="col-sm-12">
    <a href="{{ route('projects5s.create') }}" class="btn btn-primary">Crear Nueva Auditoria</a>
  </div>
</div>
<hr>
<div class="row">
  <div class="col-sm-12">
    <table class="table table-bordered">
      <thead>
          <tr>
            <th scope="col">#</th>
            <th scope="col">Descripción</th>
            <th scope="col">Indicador</th>
            <th scope="col">Centro</th>
            <th scope="col">Fecha.Registro</th>
            <th scope="col">&nbsp;</th>
            <th scope="col">&nbsp;</th>
            <th scope="col">&nbsp;</th>
          </tr>
        </thead>
      <tbody>
          @forelse($data as $item)
            <tr>
                <td scope="row">
                  <input type="hidden" value="{{ $item->id }}" id="hdf_codigo">
              <input type="hidden" value="{{ $item->Id_estado }}" id="hdf_codEstado">
                  {{ $item->id }}
                </td>
                <td>{{ $item->titulo }}</td>
                <td>{{ $item->nombre }}</td>
                <td>{{ $item->vc_sede }}</td>
                <td>{{ $item->created_at }}</td>
                <td>
                  @if($item->Id_estado == 1)
                    <a class="btn btn-outline-secondary"
                  href="{{ route('projects5s.index',['audit'=>$item->id]) }}">  Auditar
                    </a>
                    @else
                    <span>Auditoria Finalizada</span>
                  @endif
                </td>
                <td>
                  <a class="btn btn-outline-secondary" id="btnAbriAuditoria">Procesar Información</a>
                </td>
                <td>
                  <a class="btn btn-danger text-white" href="{{route('projects5s.delete',$item->id)}}">Eliminar</a>
                </td>
              </tr>
            @empty
            <td colspan="8"><h3>No hay proyectos para mostrar</h3></td>
          @endforelse
      </tbody>
    </table>
  </div>
</div>