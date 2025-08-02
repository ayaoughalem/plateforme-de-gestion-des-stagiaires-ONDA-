<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Ajouter Stagiaire</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f2f2f2;
      margin: 0;
      padding: 20px;
    }

    .container {
      max-width: 900px;
      margin: auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
    }

    h1, h2 {
      text-align: center;
      color: #333;
    }

    .form-group {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      margin-bottom: 20px;
    }

    .form-row {
      flex: 0 0 48%;
      margin-bottom: 15px;
      display: flex;
      flex-direction: column;
    }

    .form-row label {
      margin-bottom: 5px;
      color: #555;
      font-weight: bold;
    }

    .form-row input,
    .form-row select {
  padding: 10px;
  border-radius: 5px;
  border: 1px solid #ccc;
  font-size: 16px;
  box-sizing: border-box;
  background-color: #f9f9f9; /* ✅ Gris clair */
}


    .error-message {
      color: red;
      font-size: 14px;
      margin-top: 5px;
    }

    .success-message {
      color: green;
      font-weight: bold;
      text-align: center;
    }

    .buttons {
      text-align: center;
      margin-top: 20px;
    }

    .saveBtn, .cancelBtn {
      background-color: #007bff;
      border: none;
      padding: 10px 20px;
      color: white;
      font-size: 16px;
      border-radius: 5px;
      margin: 5px;
      cursor: pointer;
    }

    .cancelBtn {
      background-color: #dc3545;
    }

    .intern-list {
      display: flex;
      flex-wrap: wrap;
      justify-content: start;
      gap: 20px;
      margin-top: 20px;
    }

    .intern-card {
      background: #f9f9f9;
      padding: 15px;
      border-radius: 10px;
      width: 180px;
      text-align: center;
    }

    .intern-card img {
      width: 100%;
      height: 150px;
      object-fit: cover;
      border-radius: 10px;
    }

    .intern-name {
      font-weight: bold;
      margin-top: 10px;
    }

    #searchInput {
      padding: 10px;
      width: 100%;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    .text-explanation {
      text-align: center;
      font-style: italic;
      color: #666;
    }
  </style>
</head>
<body>

<div class="container">
  <h1>Ajouter un Nouveau Stagiaire</h1>

  <form class="edit-form" method="POST" action="{{ route('intern.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
      <div class="form-row">
        <label for="firstName"><i class="fas fa-user"></i> Prénom</label>
        <input type="text" id="firstName" name="firstName" value="{{ old('firstName') }}" />
        @error('firstName') <p class="error-message">{{ $message }}</p> @enderror
      </div>
      <div class="form-row">
        <label for="lastName"><i class="fas fa-user"></i> Nom</label>
        <input type="text" id="lastName" name="lastName" value="{{ old('lastName') }}" />
        @error('lastName') <p class="error-message">{{ $message }}</p> @enderror
      </div>
    </div>

    <div class="form-group">
      <div class="form-row">
        <label for="age"><i class="fas fa-birthday-cake"></i> Âge</label>
        <input type="number" id="age" name="age" value="{{ old('age') }}" min="16" max="50" />
        @error('age') <p class="error-message">{{ $message }}</p> @enderror
      </div>
      <div class="form-row">
        <label for="cin"><i class="fas fa-id-card-alt"></i> CIN</label>
        <input type="text" id="cin" name="cin" value="{{ old('cin') }}" />
        @error('cin') <p class="error-message">{{ $message }}</p> @enderror
      </div>
    </div>

    <div class="form-group">
      <div class="form-row">
        <label for="phone"><i class="fas fa-phone"></i> Téléphone</label>
        <input type="text" id="phone" name="phone" value="{{ old('phone') }}" />
        @error('phone') <p class="error-message">{{ $message }}</p> @enderror
      </div>
      <div class="form-row">
        <label for="address"><i class="fas fa-map-marker-alt"></i> Adresse</label>
        <input type="text" id="address" name="address" value="{{ old('address') }}" />
        @error('address') <p class="error-message">{{ $message }}</p> @enderror
      </div>
    </div>

    <!-- ✅ Champ Service bien placé ici -->
    <div class="form-group">
      <div class="form-row">
        <label for="service_id"><i class="fas fa-building"></i> Service</label>
        <select id="service_id" name="service_id">
          <option value="">-- Sélectionner un service --</option>
          @foreach($services as $service)
            <option value="{{ $service->id }}">{{ $service->nom }}</option>
          @endforeach
        </select>
        @error('service_id') <p class="error-message">{{ $message }}</p> @enderror
      </div>
    </div>

    <div class="form-group">
      <div class="form-row">
        <label for="school"><i class="fas fa-graduation-cap"></i> École</label>
        <input type="text" id="school" name="school" value="{{ old('school') }}" />
        @error('school') <p class="error-message">{{ $message }}</p> @enderror
      </div>
      <div class="form-row">
        <label for="startDate"><i class="fas fa-calendar-alt"></i> Début</label>
        <input type="date" id="startDate" name="startDate" value="{{ old('startDate') }}" />
        @error('startDate') <p class="error-message">{{ $message }}</p> @enderror
      </div>
    </div>

    <div class="form-group">
      <div class="form-row">
        <label for="endDate"><i class="fas fa-calendar-alt"></i> Fin</label>
        <input type="date" id="endDate" name="endDate" value="{{ old('endDate') }}" />
        @error('endDate') <p class="error-message">{{ $message }}</p> @enderror
      </div>
    </div>

    @if(session('success'))
      <p class="success-message">{{ session('success') }}</p>
    @endif

    <div class="buttons">
      <button type="submit" class="saveBtn"><i class="fas fa-save"></i> Enregistrer</button>
      <button type="reset" class="cancelBtn"><i class="fas fa-times"></i> Effacer</button>
    </div>
  </form>
</div>

</body>
</html>
