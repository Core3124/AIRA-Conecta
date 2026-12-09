@php
    $mensajeEstado = $student->isActive()
        ? '¿Desactivar la cuenta de ' . $student->name . '? No podrá postularse ni modificar su perfil hasta que la actives de nuevo.'
        : '¿Activar la cuenta de ' . $student->name . '? Podrá postularse y modificar su perfil con normalidad.';

    $mensajeEliminar = '¿Eliminar la cuenta de ' . $student->name . '? Se eliminarán también su perfil y sus ' . $total . ' postulaciones. Esta acción no se puede deshacer.';
@endphp

<div class="flex items-center gap-3">
    <form method="POST" action="{{ route('admin.estudiantes.status', $student) }}" onsubmit="return confirm(@js($mensajeEstado))">
        @csrf
        @method('PATCH')
        <button type="submit" class="text-amber-600 font-semibold hover:underline">
            {{ $student->isActive() ? 'Desactivar' : 'Activar' }}
        </button>
    </form>

    <form method="POST" action="{{ route('admin.estudiantes.destroy', $student) }}" onsubmit="return confirm(@js($mensajeEliminar))">
        @csrf
        @method('DELETE')
        <button type="submit" class="text-red-600 font-semibold hover:underline">Eliminar</button>
    </form>
</div>