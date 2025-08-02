@extends('pages.dashboard.main')

@section('content')
<div class="container">
    <h2>Stagiaires du service: {{ $service->name ?? ('Service #' . $service->id) }}</h2>

    <div class="actions" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin:12px 0;">
        <form id="searchForm" action="{{ route('interns.byService', $service->id) }}" method="GET" style="display:flex;gap:8px;align-items:center;">
            <input type="text" name="q" id="q" value="{{ $q }}" placeholder="Chercher par première lettre (ex: A)" />
            <button id="searchBtn" type="submit">Chercher</button>
        </form>

        <form action="{{ route('interns.storeInline', $service->id) }}" method="POST" style="margin-left:auto;display:flex;gap:8px;align-items:center;">
            @csrf
            <input required name="fullname" placeholder="Nom complet" />
            <input name="email" placeholder="Email" />
            <input name="phone" placeholder="Téléphone" />
            <input required name="cin" placeholder="CIN" />
            <input type="date" name="startDate" />
            <input type="date" name="endDate" />
            <button type="submit">Ajouter</button>
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div id="tableWrap">
        @include('interns.partials.table', ['interns' => $interns, 'service' => $service])
    </div>
</div>

<script>
document.getElementById('searchForm').addEventListener('submit', function(e) {
    var btn = document.getElementById('searchBtn');
    btn.disabled = true;
    var original = btn.textContent;
    btn.textContent = 'Recherche...';
    // Allow normal GET submit; button visual becomes interactive
});
const q = document.getElementById('q');
q.addEventListener('input', function() {
    // live filter on first letter
    if (q.value.length >= 1) {
        const params = new URLSearchParams({ q: q.value.charAt(0) });
        window.location = '{{ route('interns.byService', $service->id) }}' + '?' + params.toString();
    }
});
</script>
@endsection
