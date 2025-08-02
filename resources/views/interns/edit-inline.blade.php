@extends('pages.dashboard.main')
@section('content')
<div class="container">
    <h2>Modifier le stagiaire (Service: {{ $service->name ?? ('#' . $service->id) }})</h2>
    <form action="{{ route('interns.updateInline', $intern->id) }}" method="POST" style="display:grid;grid-template-columns:repeat(2, minmax(200px, 1fr));gap:12px;max-width:800px;">
        @csrf
        @method('PUT')
        <label>Nom complet
            <input name="fullname" value="{{ old('fullname', $intern->fullname) }}" required />
        </label>
        <label>Email
            <input name="email" value="{{ old('email', $intern->email) }}" />
        </label>
        <label>Téléphone
            <input name="phone" value="{{ old('phone', $intern->phone) }}" />
        </label>
        <label>CIN
            <input name="cin" value="{{ old('cin', $intern->cin) }}" required />
        </label>
        <label>Début
            <input type="date" name="startDate" value="{{ old('startDate', $intern->startDate) }}" />
        </label>
        <label>Fin
            <input type="date" name="endDate" value="{{ old('endDate', $intern->endDate) }}" />
        </label>
        <div style="grid-column:1/-1;display:flex;gap:8px;">
            <button type="submit">Enregistrer</button>
            <a href="{{ route('interns.byService', $service->id) }}">Annuler</a>
        </div>
    </form>
</div>
@endsection
