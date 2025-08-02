@extends('layouts.dashboard')

@section('content')

<h2 class="page-title">Stagiaires du service : {{ $service->nom }}</h2>

<div class="search-container" style="margin-bottom: 20px;">
  <input type="text" id="search-input" class="search-input" placeholder="Recherche par nom…" oninput="filterByLetter()" />
  <button class="search-btn"><i class="fas fa-search"></i></button>
</div>

<div class="table-container">
  <div class="add-new-intern-button" style="margin-bottom:20px;">
    <button onclick="openAddForm()"><i class="fas fa-plus"></i> Ajouter un nouveau stagiaire</button>
  </div>

  @if($interns->isNotEmpty())
  <div class="export-buttons" style="margin-bottom:15px;">
    <a href="{{ route('interns.export.pdf') }}"><i class="fas fa-file-pdf"></i> Exporter en PDF</a>
    <a href="{{ route('interns.export.excel') }}"><i class="fas fa-file-excel"></i> Exporter en Excel</a>
  </div>
  @endif

  <table>
    <thead>
      <tr>
        <th>ID</th><th>Image</th><th>Prénom</th><th>Nom</th><th>Âge</th><th>CIN</th>
        <th>Téléphone</th><th>Adresse</th><th>École</th><th>Secteur</th>
        <th>Date de début</th><th>Date de fin</th><th></th>
      </tr>
    </thead>
    <tbody>
      @forelse ($interns as $intern)
      <tr>
        <td>{{ $intern->id }}</td>
        <td><img src="{{ asset($intern->image) }}" alt="" class="intern-image"/></td>
        <td>{{ $intern->firstName }}</td>
        <td>{{ $intern->lastName }}</td>
        <td>{{ $intern->age }}</td>
        <td>{{ $intern->cin }}</td>
        <td>{{ $intern->phone }}</td>
        <td>{{ $intern->address }}</td>
        <td>{{ $intern->school }}</td>
        <td>{{ $intern->service->nom }}</td>
        <td>{{ $intern->startDate }}</td>
        <td>{{ $intern->endDate }}</td>
        <td>
          <form action="{{ route('interns.destroy', $intern->id) }}" method="POST" style="display:inline;">
            @csrf @method('DELETE')
            <button type="submit"><i class="fas fa-trash"></i></button>
          </form>
          <button onclick="openEditForm({{ $intern->id }})"><i class="fas fa-edit"></i></button>
          <a href="{{ route('interns.attestation',$intern->id) }}" target="_blank"><i class="fas fa-print"></i></a>
        </td>
      </tr>
      @empty
        <tr><td colspan="13" style="text-align:center">Aucun stagiaire dans ce service.</td></tr>
      @endforelse
    </tbody>
  </table>

  {{-- Pagination --}}
  <div class="pagination-links">
    {{ $interns->links() }}
  </div>
</div>

{{-- Include ici tes overlay add/edit déjà codés --}}
<style>
    .pagination-links nav {
    display: flex;
    justify-content: center;
    margin-top: 25px;
}

.pagination-links .pagination {
    display: flex;
    list-style: none;
    padding: 0;
    border-radius: 5px;
    background: #f4f4f4;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
}

.pagination-links .pagination li {
    margin: 0 4px;
}

.pagination-links .pagination li a,
.pagination-links .pagination li span {
    display: inline-block;
    padding: 8px 14px;
    background: white;
    color: #007bff;
    text-decoration: none;
    border: 1px solid #ddd;
    border-radius: 4px;
    transition: background-color 0.2s, color 0.2s;
}

.pagination-links .pagination li a:hover {
    background-color: #007bff;
    color: white;
}

.pagination-links .pagination .active span {
    background-color: #007bff;
    color: white;
    border-color: #007bff;
    font-weight: bold;
}

.pagination-links .pagination .disabled span {
    color: #ccc;
    cursor: not-allowed;
    background-color: #f9f9f9;
}

<script>
  function filterByLetter() {
    const q = document.getElementById('search-input').value.toLowerCase();
    document.querySelectorAll('tbody tr').forEach(tr => {
      const name = tr.children[2]?.textContent.toLowerCase();
      tr.style.display = name?.startsWith(q) ? '' : 'none';
    });
  }
</script>

@endsection
