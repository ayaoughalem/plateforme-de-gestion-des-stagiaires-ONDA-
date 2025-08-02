<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stagiaires — {{ $service->nom }}</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('css/default-styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css"/>

    <style>
        .search-wrap { display:flex; gap:8px; align-items:center; flex-wrap:wrap; margin:12px 0; }
        .search-wrap input[type="text"] { padding:8px 10px; border:1px solid #ddd; border-radius:8px; width:180px; }
        .btn { padding:8px 10px; border-radius:8px; border:1px solid #ddd; background:#fff; cursor:pointer; }
        .btn:disabled { opacity:.5; cursor:not-allowed; }

        table.interns-table { width:100%; border-collapse:collapse; }
        .interns-table th, .interns-table td { border-bottom:1px solid #eee; padding:8px 6px; text-align:left; }
        .interns-table tbody tr:hover { background:#fafafa; }

        /* Carte (fiche) au survol */
        .hover-card {
            position: fixed; z-index: 9999; display: none;
            min-width: 260px; max-width: 360px; padding: 12px;
            background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,.08);
            pointer-events: none; /* pas d'interaction, juste info */
            font-size: 13px;
        }
        .hover-card h4 { margin: 0 0 6px 0; font-size: 14px; }
        .hover-card .row { display:flex; gap:8px; margin:3px 0; }
        .hover-card .label { width: 90px; color:#6b7280; }
        .pagination-bar { display:flex; align-items:center; gap:10px; flex-wrap:wrap; margin-top:12px; }
    </style>
</head>
<body>
    @include('partials.sidebar')
    @include('partials.navbar-connected')

    <main class="main" style="padding: 20px; margin-left:260px;">
        <h2 class="page-title">Stagiaires du service : {{ $service->nom }}</h2>

        {{-- Recherche par première lettre (en base) --}}
        <form method="GET"
              action="{{ route('dashboard.stagiaires.byService', $service->id) }}"
              id="searchForm"
              class="search-wrap">
            <input type="text"
                   name="q"
                   id="q"
                   maxlength="1"
                   value="{{ $q }}"
                   placeholder="Première lettre (ex: A)" />
            <button id="searchBtn" type="submit" class="btn">
                <i class="fas fa-search"></i> Chercher
            </button>
            @if($q !== '')
                <a class="btn" href="{{ route('dashboard.stagiaires.byService', $service->id) }}">Effacer</a>
            @endif
        </form>

        {{-- Ajouter un stagiaire dans ce service --}}
        <details style="margin:12px 0;">
            <summary style="cursor:pointer;">Ajouter un nouveau stagiaire (service : {{ $service->nom }})</summary>
            <form action="{{ route('intern.store') }}" method="POST" enctype="multipart/form-data"
                  style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:10px;margin-top:10px;">
                @csrf
                <input type="hidden" name="service_id" value="{{ $service->id }}" />
                <input name="firstname" placeholder="Prénom" required />
                <input name="lastname" placeholder="Nom" required />
                <input name="age" placeholder="Âge" type="number" min="14" />
                <input name="cin" placeholder="CIN" />
                <input name="phone" placeholder="Téléphone" />
                <input name="address" placeholder="Adresse" />
                <input name="school" placeholder="École" />
                <input name="startdate" type="date" />
                <input name="enddate" type="date" />
                <input name="image" type="file" accept="image/*" />
                <button type="submit" class="btn">
                    <i class="fas fa-plus"></i> Ajouter
                </button>
            </form>
        </details>

        {{-- Tableau des stagiaires (6 par page) --}}
        <div class="table-container" style="margin-top:10px;overflow:auto;">
            <table class="interns-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Prénom</th>
                        <th>Nom</th>
                        <th>Âge</th>
                        <th>CIN</th>
                        <th>Téléphone</th>
                        <th>Adresse</th>
                        <th>École</th>
                        <th>Début</th>
                        <th>Fin</th>
                        <th style="width:180px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($interns as $intern)
                    <tr class="intern-row"
                        data-name="{{ $intern->firstName }} {{ $intern->lastName }}"
                        data-cin="{{ $intern->cin }}"
                        data-phone="{{ $intern->phone }}"
                        data-address="{{ $intern->address }}"
                        data-school="{{ $intern->school }}"
                        data-age="{{ $intern->age }}"
                        data-start="{{ $intern->startDate }}"
                        data-end="{{ $intern->endDate }}">
                        <td>{{ $interns->firstItem() + $loop->index }}</td>
                        <td>
                            <img src="{{ asset($intern->image ?? '/images/intern.png') }}"
                                 alt=""
                                 style="width:42px;height:42px;border-radius:50%;object-fit:cover;">
                        </td>
                        <td>{{ $intern->firstName }}</td>
                        <td>{{ $intern->lastName }}</td>
                        <td>{{ $intern->age }}</td>
                        <td>{{ $intern->cin }}</td>
                        <td>{{ $intern->phone }}</td>
                        <td>{{ $intern->address }}</td>
                        <td>{{ $intern->school }}</td>
                        <td>{{ $intern->startDate }}</td>
                        <td>{{ $intern->endDate }}</td>
                        <td>
                            {{-- Supprimer --}}
                            <form action="{{ route('interns.destroy', $intern->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn" onclick="return confirm('Supprimer ce stagiaire ?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>

                            {{-- Modifier (inline) --}}
                            <button type="button" class="btn" onclick="toggleEditForm({{ $intern->id }})">
                                <i class="fas fa-edit"></i>
                            </button>

                            {{-- Attestation --}}
                            <a class="btn" href="{{ route('interns.attestation', $intern->id) }}" target="_blank" title="Attestation">
                                <i class="fas fa-print"></i>
                            </a>
                        </td>
                    </tr>

                    {{-- Formulaire d’édition inline --}}
                    <tr id="edit-row-{{ $intern->id }}" style="display:none;background:#fafafa;">
                        <td colspan="12">
                            <form action="{{ route('interns.update', $intern->id) }}" method="POST" enctype="multipart/form-data"
                                  style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:10px;padding:10px;">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="service_id" value="{{ $service->id }}" />
                                <input name="edit-firstname" value="{{ $intern->firstName }}" placeholder="Prénom" required />
                                <input name="edit-lastname"  value="{{ $intern->lastName }}"  placeholder="Nom" required />
                                <input name="edit-age"       value="{{ $intern->age }}"       placeholder="Âge" type="number" min="14" />
                                <input name="edit-cin"       value="{{ $intern->cin }}"       placeholder="CIN" />
                                <input name="edit-phone"     value="{{ $intern->phone }}"     placeholder="Téléphone" />
                                <input name="edit-address"   value="{{ $intern->address }}"   placeholder="Adresse" />
                                <input name="edit-school"    value="{{ $intern->school }}"    placeholder="École" />
                                <input name="edit-startdate" value="{{ $intern->startDate }}" type="date" />
                                <input name="edit-enddate"   value="{{ $intern->endDate }}"   type="date" />
                                <input name="image" type="file" accept="image/*" />
                                <button type="submit" class="btn">
                                    <i class="fas fa-save"></i> Enregistrer
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="12" style="text-align:center;">Aucun stagiaire trouvé pour ce service.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination + Numérotation --}}
        <div class="pagination-bar">
            <div>
                Page {{ $interns->currentPage() }} / {{ $interns->lastPage() }} — Total : {{ $interns->total() }}
            </div>
            <div class="pagination-links">
                {{ $interns->onEachSide(1)->links() }}
            </div>
        </div>
    </main>

    {{-- Carte (fiche) au survol --}}
    <div id="hoverCard" class="hover-card" aria-hidden="true"></div>

    <script>
    function toggleEditForm(id) {
        const row = document.getElementById('edit-row-' + id);
        if (row) {
            row.style.display = (row.style.display === 'none' || row.style.display === '') ? 'table-row' : 'none';
        }
    }

    // Bouton Chercher : actif seulement si un caractère est saisi
    const qInput = document.getElementById('q');
    const searchBtn = document.getElementById('searchBtn');
    function refreshSearchBtn() {
        if (!qInput || !searchBtn) return;
        const val = (qInput.value || '').trim();
        const ok = val.length >= 1;
        searchBtn.disabled = !ok;
        searchBtn.innerHTML = ok
            ? '<i class="fas fa-search"></i> Chercher "' + val[0].toUpperCase() + '"'
            : '<i class="fas fa-search"></i> Chercher';
    }
    if (qInput) {
        qInput.addEventListener('input', refreshSearchBtn);
        // Entrée déclenche la recherche si 1 caractère
        qInput.addEventListener('keydown', function(e){
            const val = (qInput.value || '').trim();
            if (e.key === 'Enter') {
                if (val.length >= 1) {
                    e.target.form.submit();
                } else {
                    e.preventDefault();
                }
            }
        });
        refreshSearchBtn();
    }

    // Fiche au survol
    const card = document.getElementById('hoverCard');
    function showCard(e, row) {
        const name = row.dataset.name || '';
        const cin  = row.dataset.cin  || '';
        const tel  = row.dataset.phone || '';
        const addr = row.dataset.address || '';
        const sch  = row.dataset.school || '';
        const age  = row.dataset.age || '';
        const sd   = row.dataset.start || '';
        const ed   = row.dataset.end || '';

        card.innerHTML = `
            <h4><i class="fas fa-id-card"></i> ${name}</h4>
            <div class="row"><div class="label">Âge</div><div>${age}</div></div>
            <div class="row"><div class="label">CIN</div><div>${cin}</div></div>
            <div class="row"><div class="label">Téléphone</div><div>${tel}</div></div>
            <div class="row"><div class="label">Adresse</div><div>${addr}</div></div>
            <div class="row"><div class="label">École</div><div>${sch}</div></div>
            <div class="row"><div class="label">Début</div><div>${sd}</div></div>
            <div class="row"><div class="label">Fin</div><div>${ed}</div></div>
        `;
        card.style.left = Math.min(e.clientX + 18, window.innerWidth - 380) + 'px';
        card.style.top  = (e.clientY + 18) + 'px';
        card.style.display = 'block';
        card.setAttribute('aria-hidden', 'false');
    }
    function hideCard() {
        card.style.display = 'none';
        card.setAttribute('aria-hidden', 'true');
    }
    document.querySelectorAll('.intern-row').forEach(function(row){
        row.addEventListener('mouseenter', function(e){ showCard(e, row); });
        row.addEventListener('mousemove', function(e){ showCard(e, row); });
        row.addEventListener('mouseleave', hideCard);
    });
    </script>
</body>
</html>
