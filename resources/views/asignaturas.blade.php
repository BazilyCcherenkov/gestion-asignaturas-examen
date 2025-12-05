<h2>Listado de Asignaturas</h2>
<ul>
@foreach(\App\Models\Asignatura::all() as $a)
    <li>{{ $a->nombre }} - {{ $a->nivel }}</li>
@endforeach
</ul>

