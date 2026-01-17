<h2>📅 Mon emploi du temps</h2>

@if($emplois->isEmpty())
    <p>Aucun emploi du temps défini.</p>
@else
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Jour</th>
                <th>Heure début</th>
                <th>Heure fin</th>
            </tr>
        </thead>
        <tbody>
            @foreach($emplois as $emploi)
                <tr>
                    <td>{{ $emploi->jour }}</td>
                    <td>{{ $emploi->heure_debut }}</td>
                    <td>{{ $emploi->heure_fin }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
