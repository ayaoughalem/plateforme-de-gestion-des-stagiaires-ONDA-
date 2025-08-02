<div class="container">
  <h1>Modifier un Stagiaire</h1>

  <div class="input-container">
    <input type="text" id="searchInput" placeholder="Filtrer les stagiaires..." />
    <i class="fas fa-filter search-icon"></i>
  </div>

  <div class="intern-list">
    @foreach ($interns as $intern)
      <div class="intern-item" style="cursor: pointer" data-id="{{ $intern->id }}">
        <div class="intern-card">
          <div class="image-card-container">
            <img src="{{ asset($intern->image) }}" alt="Stagiaire {{ $intern->id }}">
          </div>
          <div class="intern-details">
            <span class="intern-id">{{ $intern->id }}</span>
            <span class="intern-name">{{ $intern->firstName }} {{ $intern->lastName }}</span>
            <span class="hidden-info" style="display: none;">
              <span class="intern-image">{{ $intern->image }}</span>
              <span class="intern-firstname">{{ $intern->firstName }}</span>
              <span class="intern-lastname">{{ $intern->lastName }}</span>
              <span class="intern-age">{{ $intern->age }}</span>
              <span class="intern-cin">{{ $intern->cin }}</span>
              <span class="intern-phone">{{ $intern->phone }}</span>
              <span class="intern-address">{{ $intern->address }}</span>
              <span class="intern-school">{{ $intern->school }}</span>
              <span class="intern-service">{{ $intern->service->nom ?? 'Non attribué' }}</span>
              <span class="intern-start-date">{{ $intern->startDate }}</span>
              <span class="intern-end-date">{{ $intern->endDate }}</span>
            </span>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  @if ($interns->isEmpty())
      <p class="text-explanation">Aucun Stagiaire !</p>
  @else
      <p id="nothing-found" class="text-explanation" style="display: none">Rien trouvé !</p>
      <p id="textExplanation" class="text-explanation">Sélectionnez un stagiaire à modifier.</p>
  @endif

  <h2 class="edit-form-h2" style="display: none">Modifier le Stagiaire Sélectionné</h2>

  <form
    id="internForm"
    class="edit-form"
    style="display: none"
    method="POST"
    action=""
    enctype="multipart/form-data"
  >
    @csrf
    @method('PUT')

    <div id="imageContainer">
      <div id="imagePreviewContainer">
        <label for="image" id="uploadLabel">
          <img id="imagePreview" src="" alt="Image stagiaire" />
          <div class="imageOverlay"></div>
        </label>
        <div id="removeImage" title="Supprimer l'image">
          <i class="fas fa-trash-alt"></i>
        </div>
      </div>
      <div id="uploadImageInfo">
        <label for="image" class="uploadLabel">Importer une Image</label>
        <input type="file" id="image" name="image" style="display: none" />
        <button type="button" id="uploadImageButton" class="uploadBtn">Uploader</button>
        <p class="uploadInfo">Fichier PNG ou JPG d'au moins 256x256 pixels</p>
      </div>
    </div>

    <div class="form-group">
      <div class="form-row">
        <label for="firstName"><i class="fas fa-user"></i> Prénom</label>
        <input type="text" id="firstName" name="firstName" />
      </div>
      <div class="form-row">
        <label for="lastName"><i class="fas fa-user"></i> Nom</label>
        <input type="text" id="lastName" name="lastName" />
      </div>
    </div>

    <div class="form-group">
      <div class="form-row">
        <label for="age"><i class="fas fa-birthday-cake"></i> Âge</label>
        <input type="number" id="age" name="age" />
      </div>
      <div class="form-row">
        <label for="cin"><i class="fas fa-id-card-alt"></i> CIN</label>
        <input type="text" id="cin" name="cin" />
      </div>
    </div>

    <div class="form-group">
      <div class="form-row">
        <label for="phone"><i class="fas fa-phone"></i> Téléphone</label>
        <input type="text" id="phone" name="phone" />
      </div>
      <div class="form-row">
        <label for="address"><i class="fas fa-map-marker-alt"></i> Adresse</label>
        <input type="text" id="address" name="address" />
      </div>
    </div>

    <div class="form-group">
      <div class="form-row">
        <label for="school"><i class="fas fa-graduation-cap"></i> École</label>
        <input type="text" id="school" name="school" />
      </div>
      <div class="form-row">
        <label for="service_id"><i class="fas fa-industry"></i> Service</label>
        <select id="service_id" name="service_id">
          @foreach ($services as $service)
            <option value="{{ $service->id }}">{{ $service->nom }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="form-group">
      <div class="form-row">
        <label for="startDate"><i class="fas fa-calendar-alt"></i> Date de début</label>
        <input type="date" id="startDate" name="startDate" />
      </div>
      <div class="form-row">
        <label for="endDate"><i class="fas fa-calendar-alt"></i> Date de fin</label>
        <input type="date" id="endDate" name="endDate" />
      </div>
    </div>

    <div class="buttons">
      <button type="submit" class="saveBtn">
        <i class="fas fa-save"></i> Enregistrer
      </button>
      <button type="button" class="cancelBtn">
        <i class="fas fa-times"></i> Annuler
      </button>
    </div>
  </form>
</div>

<!-- ✅ Script intégré -->
<script>
document.querySelectorAll('.intern-item').forEach(item => {
  item.addEventListener('click', () => {
    const id = item.dataset.id;
    const hidden = item.querySelector('.hidden-info');

    const form = document.getElementById('internForm');
    const h2 = document.querySelector('.edit-form-h2');
    const actionURL = `/dashboard/edit-intern/${id}`;
    form.action = actionURL;

    document.getElementById('firstName').value = hidden.querySelector('.intern-firstname').textContent.trim();
    document.getElementById('lastName').value = hidden.querySelector('.intern-lastname').textContent.trim();
    document.getElementById('age').value = hidden.querySelector('.intern-age').textContent.trim();
    document.getElementById('cin').value = hidden.querySelector('.intern-cin').textContent.trim();
    document.getElementById('phone').value = hidden.querySelector('.intern-phone').textContent.trim();
    document.getElementById('address').value = hidden.querySelector('.intern-address').textContent.trim();
    document.getElementById('school').value = hidden.querySelector('.intern-school').textContent.trim();
    document.getElementById('startDate').value = hidden.querySelector('.intern-start-date').textContent.trim();
    document.getElementById('endDate').value = hidden.querySelector('.intern-end-date').textContent.trim();

    // Mise à jour de l'image
    const image = hidden.querySelector('.intern-image').textContent.trim();
    document.getElementById('imagePreview').src = `/${image.replace(/^\/+/, '')}`;

    // Sélection du service
    const serviceText = hidden.querySelector('.intern-service').textContent.trim();
    const serviceSelect = document.getElementById('service_id');
    for (let opt of serviceSelect.options) {
      if (opt.textContent.trim() === serviceText) {
        opt.selected = true;
        break;
      }
    }

    // Afficher le formulaire
    form.style.display = 'block';
    h2.style.display = 'block';
  });
});

// Bouton Annuler
document.querySelector('.cancelBtn').addEventListener('click', () => {
  document.getElementById('internForm').style.display = 'none';
  document.querySelector('.edit-form-h2').style.display = 'none';
});
</script>
