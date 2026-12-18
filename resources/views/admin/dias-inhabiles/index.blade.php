@extends('layouts.app')

@section('title', 'Días cerrados')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
  <div class="max-w-4xl mx-auto px-4">
    <div class="mb-6">
      <h1 class="text-3xl font-bold text-gray-900">
        <i class="fas fa-calendar-xmark mr-3" style="color: rgba(201,162,74,.92)"></i>
        Días cerrados
      </h1>
      <p class="text-gray-600 mt-1">En estos días no se puede agendar, ni en la página ni desde el admin.</p>
    </div>

    @if ($m = session('success'))
      <div class="mb-4 p-4 rounded-lg bg-green-50 border border-green-200 text-green-800">{{ $m }}</div>
    @endif
    @if ($errors->any())
      <div class="mb-4 p-4 rounded-lg bg-red-50 border border-red-200 text-red-800">{{ $errors->first() }}</div>
    @endif

    @if ($citasEnDiasCerrados->isNotEmpty())
      <div class="mb-6 p-4 rounded-lg bg-yellow-50 border border-yellow-200 text-yellow-900">
        <p class="font-semibold mb-2"><i class="fas fa-triangle-exclamation mr-2"></i>Citas que ya estaban agendadas en un día cerrado. Hay que moverlas o cancelarlas:</p>
        <ul class="text-sm space-y-1">
          @foreach ($citasEnDiasCerrados as $c)
            <li>
              <a class="underline" href="{{ url('/admin/citas/'.$c->id_cita.'/edit') }}">Cita #{{ $c->id_cita }}</a>
              — {{ \Carbon\Carbon::parse($c->fecha_cita)->locale('es')->isoFormat('D [de] MMMM YYYY') }} a las {{ substr($c->hora_cita, 0, 5) }}
              — {{ $c->nombre ?? 'Cliente' }} ({{ $c->motivo }})
            </li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('admin.dias-inhabiles.store') }}" class="bg-white rounded-xl shadow p-4 mb-6 flex flex-col sm:flex-row gap-3 sm:items-end">
      @csrf
      <label class="flex-1">
        <span class="block text-sm text-gray-600 mb-1">Fecha</span>
        <input type="date" name="fecha" value="{{ old('fecha') }}" required class="w-full border rounded-lg px-3 py-2">
      </label>
      <label class="flex-[2]">
        <span class="block text-sm text-gray-600 mb-1">Motivo</span>
        <input type="text" name="motivo" value="{{ old('motivo') }}" maxlength="150" required placeholder="Ej. Navidad, vacaciones, inventario" class="w-full border rounded-lg px-3 py-2">
      </label>
      <button class="px-5 py-2 rounded-lg font-semibold" style="background: linear-gradient(135deg, var(--bb-gold), var(--bb-gold-2)); color:#111827;">
        <i class="fas fa-plus mr-1"></i> Cerrar día
      </button>
    </form>

    <div class="bg-white rounded-xl shadow divide-y">
      @forelse ($dias as $d)
        <div class="flex items-center justify-between p-4 {{ $d->fecha->isPast() && !$d->fecha->isToday() ? 'opacity-50' : '' }}">
          <div>
            <div class="font-semibold text-gray-900 capitalize">{{ $d->fecha->locale('es')->isoFormat('dddd D [de] MMMM YYYY') }}</div>
            <div class="text-sm text-gray-600">{{ $d->motivo }}</div>
          </div>
          <form method="POST" action="{{ route('admin.dias-inhabiles.destroy', $d) }}" onsubmit="return confirm('¿Abrir otra vez este día para agendar?')">
            @csrf @method('DELETE')
            <button class="text-sm text-red-600 hover:underline">Volver a abrir</button>
          </form>
        </div>
      @empty
        <p class="p-4 text-gray-500">No hay días cerrados.</p>
      @endforelse
    </div>
  </div>
</div>
@endsection
