<x-layout>
    {{-- Section general 1 --}}
    <section class="container">
        <div class="row">
            <div class="col-12 mt-5">
                <h2 class="h1 text-center">I DRAGHI CROMATICI</h2>
                <h3 class=" text-center">Servitori di Tiamat</h3>
                <img src="https://www.worldanvil.com/uploads/images/454c42fd322cbf3eec9748d338740311.jpg" alt="Draghi Cromatici" class="img-fluid">
                @foreach ($draghiCromatici as $drago )
                <div class="col-12">
                    <x-card
                    colore="{{$drago['colore']}}"
                    id="{{$drago['id']}}"
                    descrizione="{{$drago['descrizione']}}"
                    storia="{{$drago['storia']}}"
                    url="{{$drago['url']}}"
                    allineamento="{{$drago['allineamento']}}"
                    
                    ></x-card>
                </div>    
                @endforeach
            </div>
            <div class="col-12 my-5">
                <h2 class="h1 text-center">I DRAGHI METALLICI</h2>
                <h3 class=" text-center">Servitori di Bahamut</h3>
                <img src="https://www.worldanvil.com/uploads/images/417978ce043dbcd8770a5a9b003ed082.jpg " alt="Draghi Metallici" class="img-fluid">

            </div>
             @foreach ($draghiMetallici as $drago )
                <div class="col-12">
                    <x-card
                    colore="{{$drago['colore']}}"
                    id="{{$drago['id']}}"
                    descrizione="{{$drago['descrizione']}}"
                    storia="{{$drago['storia']}}"
                    url="{{$drago['url']}}"
                    allineamento="{{$drago['allineamento']}}"
                    
                    ></x-card>
                </div> 
                @endforeach   
        </div>
    </section>
    {{-- Section general 1 end--}}

</x-layout>