
@props(['train'])
<div class="card h-100">
    <div class="card-body">
        <h5 class="card-title">{{ $train->azienda }}</h5>
        <p class="card-text">
            <strong>Codice treno:</strong> {{ $train->codice_treno }}<br>
            <strong>Stazione partenza:</strong> {{ $train->stazione_partenza }}<br>
            <strong>Stazione arrivo:</strong> {{ $train->stazione_arrivo }}<br>
            <strong>Orario partenza:</strong> {{ $train->orario_partenza }}<br>
            <strong>Orario arrivo:</strong> {{ $train->orario_arrivo }}<br>
            <strong>Totale carrozze:</strong> {{ $train->totale_carrozze }}<br>
            <strong>In orario:</strong> {{ $train->in_orario ? 'Sì' : 'No' }}<br>
            <strong>Cancellato:</strong> {{ $train->cancellato ? 'Sì' : 'No' }}
        </p>
    </div>
</div>