<h1>Statistiques</h1>
<div class="allstats-container">
  <div class="card">
    <div class="title">Stagiaires</div>
    <div class="stats-container">
      <i class="fas fa-users icon"></i>
      <span class="stats interns">{{ $internCount > 0 ? $internCount : 0 }}</span>
    </div>
  </div>

  

  <div class="card">
    <div class="title">Service</div>
    <div class="stats-container">
      <i class="fas fa-building icon"></i>
      <span class="stats sectors">{{ $sectorsCount > 0 ? $sectorsCount : 0 }}</span>
    </div>
  </div>

  <div class="card">
    <div class="title">Stagiaires proches de la fin</div>
    <div class="stats-container">
      <i class="fas fa-graduation-cap icon"></i>
      <span class="stats near-completion">{{ $nearCompletionCount > 0 ? $nearCompletionCount : 0 }}</span>
    </div>
  </div>
</div>

<h1>Stagiaires</h1>
@if(isset($service))
  <h3 class="text-center my-4">Liste des stagiaires - {{ $service->nom }}</h3>
@endif
<div class="interns-container">
@if($interns->isNotEmpty())
  @foreach ($interns as $intern)
  <div class="intern-card" onclick="showInternDetails({{ $intern->id }})">
    <div class="image-container">
      <img
        class="intern-image-card"
        src="{{ asset($intern->image) }}"
        alt="Image du stagiaire"
      />
    </div>
    <div class="details">
      <h3 class="name">
      @php
        $fullName = $intern->firstName . ' ' . $intern->lastName;
        $shortName = strlen($fullName) > 8 ? substr($fullName, 0, 8) . '.' : $fullName;
        echo $shortName;
      @endphp
      </h3>
      <p class="service">
        @php
          $sector = $intern->service->nom ?? 'Non attribué';
          $shortSec = strlen($sector) > 10 ? substr($sector, 0, 10) . '.' : $sector;
          echo $shortSec;
        @endphp
      </p>
      <span>{{ $intern->id }}</span>
    </div>
  </div>

  <div id="overlay-container-{{ $intern->id }}" class="overlay-container" style="display:none;">
    <div class="overlay-card-info">
      <div class="overlay-card">
        <div class="close-button" onclick="hideInternDetails({{ $intern->id }})">×</div>
        <div class="image-container">
          <img class="overlay-image" src="{{ asset($intern->image) }}" alt="Image du stagiaire" />
        </div>
        <div class="details">
          <h3 class="overlay-name">{{ $intern->firstName }} {{ $intern->lastName }}</h3>
          <p class="overlay-sector">{{ $intern->service->nom ?? 'Non attribué' }}</p>

          <ul class="overlay-info">
            <li><strong>ID :</strong> <span class="overlay-id">{{ $intern->id }}</span></li>
            <li><strong>Prénom :</strong> <span class="overlay-firstname">{{ $intern->firstName }}</span></li>
            <li><strong>Nom :</strong> <span class="overlay-lastname">{{ $intern->lastName }}</span></li>
            <li><strong>Âge :</strong> <span class="overlay-age">{{ $intern->age }}</span></li>
            <li><strong>CIN :</strong> <span class="overlay-cin">{{ $intern->cin }}</span></li>
            <li><strong>Téléphone :</strong> <span class="overlay-phone">{{ $intern->phone }}</span></li>
            <li><strong>Adresse :</strong> <span class="overlay-address">{{ $intern->address }}</span></li>
            <li><strong>École :</strong> <span class="overlay-school">{{ $intern->school }}</span></li>
            <li><strong>Service :</strong> <span class="overlay-service">{{ $intern->service->nom ?? 'Non attribué' }}</span></li>
            <li><strong>Date de début :</strong> <span class="overlay-startdate">{{ $intern->startDate }}</span></li>
            <li><strong>Date de fin :</strong> <span class="overlay-enddate">{{ $intern->endDate }}</span></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
  @endforeach
@else
<p class="text-explanation">Aucun stagiaire !</p>
@endif
</div>

<h1>Détails des stagiaires</h1>
<div class="search-container" style="position:relative;">
  <input type="text" id="search-input" class="search-input" placeholder="Rechercher..." value="{{ request('search','') }}" />
  <button id="search-btn" class="search-btn" onclick="startSearch()">
    <i class="fas fa-search"></i> 
  </button>

  {{-- Suggestions sous la barre --}}
  <ul id="search-suggestions" style="display:none; position:absolute; left:0; right:0; top:100%; margin-top:6px;
       background:#fff; border:1px solid #e5e7eb; border-radius:10px; box-shadow:0 8px 20px rgba(0,0,0,.06);
       list-style:none; padding:6px 0; z-index:50; max-height:260px; overflow:auto;">
    {{-- éléments injectés en JS --}}
  </ul>
</div>


<div class="table-container">
  <div class="add-new-intern-button">
    <button onclick="openAddForm()"><i class="fas fa-plus"></i> Ajouter un nouveau stagiaire</button>
  </div>

  @if($interns->isNotEmpty())
  <div class="export-buttons">
    <a href="{{ route('interns.export.pdf') }}">
      <i class="fas fa-file-pdf"></i> Exporter en PDF
    </a>
    <a href="{{ route('interns.export.excel') }}">
      <i class="fas fa-file-excel"></i> Exporter en Excel
    </a>
  </div>
  @endif

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Image</th>
        <th>Prénom</th>
        <th>Nom</th>
        <th>Âge</th>
        <th>CIN</th>
        <th>Téléphone</th>
        <th>Adresse</th>
        <th>École</th>
        <th>Secteur</th>
        <th>Date de début</th>
        <th>Date de fin</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      @if($interns->isEmpty())
      <tr class="no-results-row">
        <td colspan="13">Aucun stagiaire !</td>
      </tr>
      @else
        <tr class="no-results-row" style="display: none">
          <td colspan="13">Aucun résultat trouvé.</td>
        </tr>
      @foreach ($interns as $intern)
      <tr>
        <td>{{ $intern->id }}</td>
        <td>
          <img
            src="{{ asset($intern->image) }}"
            alt="Image du stagiaire"
            class="intern-image"
          />
        </td>
        <td>{{ $intern->firstName }}</td>
        <td>{{ $intern->lastName }}</td>
        <td>{{ $intern->age }}</td>
        <td>{{ $intern->cin }}</td>
        <td>{{ $intern->phone }}</td>
        <td>{{ $intern->address }}</td>
        <td>{{ $intern->school }}</td>
        <td>{{ $intern->service->nom ?? 'Non attribué' }}</td>
        <td>{{ $intern->startDate }}</td>
        <td>{{ $intern->endDate }}</td>
        <td>
   <form action="{{ route('interns.destroy', ['id' => $intern->id]) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger" title="Supprimer">
        <i class="fas fa-trash"></i>
    </button>
</form>



          <button class="modify-btn" onclick="openEditForm({{ $intern->id }})">
            <i class="fas fa-edit"></i>
          </button>

          <a href="{{ route('interns.attestation', ['id' => $intern->id]) }}" class="print-btn" target="_blank" title="Imprimer">
            <i class="fas fa-print"></i>
          </a>
        </td>
      </tr>
      @endforeach
      @endif
    </tbody>
  </table>
</div>
{{-- ✅ Pagination centrée, en bas de la page (sous le tableau) --}}
@if($interns instanceof \Illuminate\Pagination\LengthAwarePaginator)
  <div class="dashboard-pagination">
    <div class="pagination-meta">
      Page {{ $interns->currentPage() }} / {{ $interns->lastPage() }} — Total : {{ $interns->total() }}
    </div>
    <div class="pagination-links">
      {{ $interns->onEachSide(1)->links() }}
    </div>
  </div>

  {{-- Styles locaux, encapsulés (n’impactent rien d’autre) --}}
  <style>
    .dashboard-pagination{
      display:flex; flex-direction:column; align-items:center; gap:10px;
      margin:18px 0 8px 0;
    }
    .dashboard-pagination .pagination-meta{
      font-weight:600; color:#1f2937;
    }
    .dashboard-pagination nav{ display:block; }
    .dashboard-pagination nav ul{
      list-style:none; margin:0; padding:0;
      display:flex; gap:8px; align-items:center; flex-wrap:wrap;
    }
    .dashboard-pagination nav ul li{ list-style:none; }
    .dashboard-pagination nav ul li a,
    .dashboard-pagination nav ul li span{
      display:inline-block; text-decoration:none;
      padding:6px 12px; border:1px solid #e5e7eb; border-radius:10px;
      color:#0f172a; background:#fff;
      box-shadow:0 4px 14px rgba(0,0,0,.04);
      line-height:1.2;
    }
    .dashboard-pagination nav ul li a:hover{ background:#f8fafc; }
    /* Page active (span courant généré par links()) */
    .dashboard-pagination nav ul li span[aria-current="page"],
    .dashboard-pagination nav ul li span.relative{
      background:#111827; color:#fff; border-color:#111827;
    }
  </style>
@endif

{{-- Formulaire édition rapide --}}
<div class="form-overlay" id="edit-form-overlay" style="display:none;">
  <div class="form-container">
    <h2>Modifier les détails du stagiaire</h2>
    <form id="edit-form" method="POST">
      @csrf
      @method('PUT')
      
      <div class="form-group">
        <label for="edit-firstname"><i class="fas fa-user"></i></label>
        <input type="text" id="edit-firstname" name="firstName" placeholder="Prénom" required />
      </div>

      <div class="form-group">
        <label for="edit-lastname"><i class="fas fa-user"></i></label>
        <input type="text" id="edit-lastname" name="lastName" placeholder="Nom" required />
      </div>

      <div class="form-group">
        <label for="edit-age"><i class="fas fa-birthday-cake"></i></label>
        <input type="number" id="edit-age" name="age" placeholder="Âge" required />
      </div>

      <div class="form-group">
        <label for="edit-cin"><i class="fas fa-id-card-alt"></i></label>
        <input type="text" id="edit-cin" name="cin" placeholder="CIN" required />
      </div>

      <div class="form-group">
        <label for="edit-phone"><i class="fas fa-phone"></i></label>
        <input type="text" id="edit-phone" name="phone" placeholder="Téléphone" required />
      </div>

      <div class="form-group">
        <label for="edit-address"><i class="fas fa-map-marker-alt"></i></label>
        <input type="text" id="edit-address" name="address" placeholder="Adresse" required />
      </div>

      <div class="form-group">
        <label for="edit-school"><i class="fas fa-graduation-cap"></i></label>
        <input type="text" id="edit-school" name="school" placeholder="École" required />
      </div>

      <div class="form-group">
        <label for="edit-service"><i class="fas fa-industry"></i></label>
        <select id="edit-service" name="service_id" required>
          @foreach($services as $service)
            <option value="{{ $service->id }}">{{ $service->nom }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-group">
        <label for="edit-startdate"><i class="fas fa-calendar-alt"></i></label>
        <input type="date" id="edit-startdate" name="startDate" required />
      </div>

      <div class="form-group">
        <label for="edit-enddate"><i class="fas fa-calendar-alt"></i></label>
        <input type="date" id="edit-enddate" name="endDate" required />
      </div>

      <div class="form-buttons">
        <button type="submit" class="submit-button">Enregistrer</button>
        <button type="button" class="cancel-button" onclick="closeEditForm()">Annuler</button>
      </div>
    </form>
  </div>
</div>

{{-- Formulaire Ajout Rapide --}}
<div class="form-overlay" id="add-form-overlay" style="display:none;">
  <div class="form-container">
    <h2>Ajouter un nouveau stagiaire</h2>

    <form id="add-form" action="{{ route('fastAdd') }}" method="POST">
      @csrf
      
      <div class="form-group">
        <label for="new-firstname"><i class="fas fa-user"></i></label>
        <input type="text" id="new-firstname" name="new-firstname" placeholder="Prénom" required />
      </div>

      <div class="form-group">
        <label for="new-lastname"><i class="fas fa-user"></i></label>
        <input type="text" id="new-lastname" name="new-lastname" placeholder="Nom" required />
      </div>

      <div class="form-group">
        <label for="new-age"><i class="fas fa-birthday-cake"></i></label>
        <input type="number" id="new-age" name="new-age" placeholder="Âge" required />
      </div>

      <div class="form-group">
        <label for="new-cin"><i class="fas fa-id-card-alt"></i></label>
        <input type="text" id="new-cin" name="new-cin" placeholder="CIN" required />
      </div>

      <div class="form-group">
        <label for="new-phone"><i class="fas fa-phone"></i></label>
        <input type="text" id="new-phone" name="new-phone" placeholder="Téléphone" required />
      </div>

      <div class="form-group">
        <label for="new-address"><i class="fas fa-map-marker-alt"></i></label>
        <input type="text" id="new-address" name="new-address" placeholder="Adresse" required />
      </div>

      <div class="form-group">
        <label for="new-school"><i class="fas fa-graduation-cap"></i></label>
        <input type="text" id="new-school" name="new-school" placeholder="École" required />
      </div>

      <div class="form-group">
        <select id="new-service" name="service_id" required>
          @foreach($services as $service)
            <option value="{{ $service->id }}">{{ $service->nom }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-group">
        <label for="new-startdate"><i class="fas fa-calendar-alt"></i></label>
        <input type="date" id="new-startdate" name="new-startdate" required />
      </div>

      <div class="form-group">
        <label for="new-enddate"><i class="fas fa-calendar-alt"></i></label>
        <input type="date" id="new-enddate" name="new-enddate" required />
      </div>

      <div class="form-buttons">
        <button type="submit" class="submit-button">Ajouter</button>
        <button type="button" class="cancel-button" onclick="closeAddForm()">Annuler</button>
      </div>
    </form>
  </div>
</div>

<!-- Script JS pour ouvrir/fermer le formulaire et pré-remplir les champs -->
<script>
  // 🔧 Fonction pour ouvrir le formulaire de modification
  function openEditForm(internId) {
    const internData = @json($interns->keyBy('id'));
    const data = internData[internId];

    if (!data) {
      alert('Stagiaire introuvable');
      return;
    }

    // Préremplir les champs avec les données du stagiaire
    document.getElementById('edit-firstname').value = data.firstName;
    document.getElementById('edit-lastname').value = data.lastName;
    document.getElementById('edit-age').value = data.age;
    document.getElementById('edit-cin').value = data.cin;
    document.getElementById('edit-phone').value = data.phone;
    document.getElementById('edit-address').value = data.address;
    document.getElementById('edit-school').value = data.school;
    document.getElementById('edit-service').value = String(data.service_id ?? '');
    document.getElementById('edit-startdate').value = data.startDate;
    document.getElementById('edit-enddate').value = data.endDate;

    // Définir l'action du formulaire pour le bon stagiaire
    const form = document.getElementById('edit-form');
    form.action = `/dashboard/edit-intern/${internId}`;

    // Afficher le formulaire de modification
    document.getElementById('edit-form-overlay').style.display = 'block';
  }

  // 🔧 Fonction pour fermer le formulaire d’édition
  function closeEditForm() {
    document.getElementById('edit-form-overlay').style.display = 'none';
  }

  // ✅ Fonction pour ouvrir le formulaire d’ajout rapide
  function openAddForm() {
    document.getElementById('add-form-overlay').style.display = 'block';
  }

  // ✅ Fonction pour fermer le formulaire d’ajout rapide
  function closeAddForm() {
    document.getElementById('add-form-overlay').style.display = 'none';
  }
  const $input = document.getElementById('search-input');
  const $list  = document.getElementById('search-suggestions');
  const $btn   = document.getElementById('search-btn');

  function clearSuggestions() {
    if (!$list) return;
    $list.innerHTML = '';
    $list.style.display = 'none';
  }

  // Lance la recherche (redirige avec ?search=..)
  function startSearch() {
    const val = ($input.value || '').trim();
    const url = new URL("{{ route('dashboard.main') }}", window.location.origin);
    if (val !== '') url.searchParams.set('search', val);
    window.location.href = url.toString();
  }

  // Expose pour ton onclick existant
  window.startSearch = startSearch;

  // Suggestions sur 1re lettre
  async function fetchSuggestions(letter) {
    try {
      const url = new URL("{{ route('interns.suggest') }}", window.location.origin);
      url.searchParams.set('letter', letter);
      const res = await fetch(url.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
      if (!res.ok) return clearSuggestions();
      const data = await res.json();
      renderSuggestions(data);
    } catch (e) {
      clearSuggestions();
    }
  }

  function renderSuggestions(items) {
    if (!$list) return;
    if (!Array.isArray(items) || items.length === 0) {
      return clearSuggestions();
    }
    $list.innerHTML = '';
    items.forEach(it => {
      const li = document.createElement('li');
      li.style.padding = '8px 12px';
      li.style.cursor = 'pointer';
      li.innerHTML = `<i class="fas fa-user" style="opacity:.7;width:16px;text-align:center;margin-right:8px;"></i>${it.name}`;
      li.addEventListener('click', () => {
        // Au clic: on filtre par la 1re lettre du nom cliqué
        const firstLetter = (it.name || '').trim().charAt(0).toUpperCase();
        const url = new URL("{{ route('dashboard.main') }}", window.location.origin);
        url.searchParams.set('search', firstLetter);
        window.location.href = url.toString();
      });
      li.addEventListener('mouseenter', () => li.style.background = '#f8fafc');
      li.addEventListener('mouseleave', () => li.style.background = 'transparent');
      $list.appendChild(li);
    });
    $list.style.display = 'block';
  }

  // Événements : frappe + Entrée + blur
  $input.addEventListener('input', (e) => {
    const v = (e.target.value || '').trim();
    if (v.length === 0) return clearSuggestions();

    const first = v.charAt(0).toUpperCase();
    // On déclenche les suggestions seulement sur 1 caractère
    if (v.length === 1 && /^[A-Za-zÀ-ÿ]$/.test(first)) {
      fetchSuggestions(first);
    } else {
      clearSuggestions();
    }
  });

  // Entrée = lancer la recherche
  $input.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') {
      e.preventDefault();
      startSearch();
    }
  });

  // Fermer les suggestions si on clique ailleurs
  document.addEventListener('click', (e) => {
    if (!$list) return;
    if (!e.target.closest('.search-container')) {
      clearSuggestions();
    }
  });
</script>
