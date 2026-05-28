<div class="card my-3">
    <div class="card-body">
        <h5 class="card-title">DRAGO {{ strtoupper($colore) }}</h5>
        <p class="card-text">{{ Str::limit($descrizione, 50) }}</p>
        <a href="{{ $id <= 5 
    ? route('chromatic', $id) 
    : route('metallic', $id) }}" class="btn ">Leggi di più</a>
    </div>
</div>
