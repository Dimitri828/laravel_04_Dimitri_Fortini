<x-layout>
    {{-- Section detail --}}
    <section class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="h1 text-center">Drago {{$drago["colore"]}} </h2>
                
            </div>
            <div class="col-12 col-md-6">
                <img src="{{$drago["url"]}}" alt="Drago {{$drago["colore"]}}" class="img-fluid p-box my-3 dragons">
            </div>
            <div class="col-12 col-md-6 align-self-center">
                <h3>Descrizione</h3>
                <p class="p-box">{{$drago["descrizione"]}}</p>
                <h3>Storia</h3>
                <p class="p-box">{{$drago["storia"]}}</p>
                <h3>Allineamento</h3>
                <p class="p-box">{{$drago["allineamento"]}}</p>
            </div>
        </div>
    </section>


    {{-- Section detail end--}}
</x-layout>