<table class="table">
    <thead>
        <tr>
            <th>Nom complet</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>CIN</th>
            <th>Dates</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @forelse($interns as $intern)
        <tr>
            <td>{{ $intern->fullname }}</td>
            <td>{{ $intern->email }}</td>
            <td>{{ $intern->phone }}</td>
            <td>{{ $intern->cin }}</td>
            <td>
                {{ $intern->startDate ? date('d/m/Y', strtotime($intern->startDate)) : '-' }}
                -
                {{ $intern->endDate ? date('d/m/Y', strtotime($intern->endDate)) : '-' }}
            </td>
            <td style="display:flex;gap:6px;">
                <a href="{{ route('interns.editInline', $intern->id) }}" class="btn btn-sm">Modifier</a>
                <form action="{{ route('interns.destroyInline', $intern->id) }}" method="POST" onsubmit="return confirm('Supprimer ce stagiaire ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6">Aucun stagiaire trouvé.</td></tr>
    @endforelse
    </tbody>
</table>

<div class="pagination">
    {{ $interns->links() }}
</div>
