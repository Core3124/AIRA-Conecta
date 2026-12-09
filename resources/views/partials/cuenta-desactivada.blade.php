@auth
    @if (auth()->user()->isStudent() && ! auth()->user()->isActive())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <p class="font-semibold">Tu cuenta está desactivada.</p>
            <p class="mt-0.5">No puedes postularte a ofertas ni modificar tu perfil. Si crees que es un error, comunícate con el administrador.</p>
        </div>
    @endif
@endauth