<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GeneralController extends Controller
{   
    public $draghiCromatici = [

    [   
        "id"=>1,
        "colore" => "Rosso",
        "descrizione" => "Il più potente e arrogante tra i draghi cromatici. Vive tra vulcani e montagne.",
        "allineamento" => "Caotico Malvagio",
        "storia" => "Nati dal fuoco e dall’avidità di Tiamat, i draghi rossi dominano con terrore e bramano tesori immensi.",
        "url" => "https://i.pinimg.com/736x/42/ae/48/42ae481474e7e39e9aee60d7f0838108.jpg"
    ],

    [   
        "id"=>2,
        "colore" => "Blu",
        "descrizione" => "Drago del deserto, intelligente e manipolatore. Controlla fulmini e tempeste.",
        "allineamento" => "Legale Malvagio",
        "storia" => "I draghi blu costruiscono regni nascosti tra le dune e amano piegare gli altri alla propria volontà.",
        "url" => "https://i.pinimg.com/736x/18/f4/47/18f44757ee3c7d66bcd6f8b57a0f49ac.jpg"
    ],

    [   
        "id"=>3,
        "colore" => "Verde",
        "descrizione" => "Astuto e crudele, abita foreste oscure e usa inganni e manipolazioni.",
        "allineamento" => "Legale Malvagio",
        "storia" => "I draghi verdi preferiscono corrompere lentamente i loro nemici invece di distruggerli subito.",
        "url" => "https://i.pinimg.com/1200x/d3/b4/39/d3b439b20c82ff4af363daaac57d7709.jpg"
    ],

    [   
        "id"=>4,
        "colore" => "Nero",
        "descrizione" => "Drago delle paludi, sadico e decadente. Soffia acido corrosivo.",
        "allineamento" => "Caotico Malvagio",
        "storia" => "I draghi neri amano vedere il lento declino di civiltà e creature viventi.",
        "url" => "https://i.pinimg.com/736x/5d/37/dc/5d37dcf3d66ed49312b1834eb42ca458.jpg"
    ],

    [   
        "id"=>5,
        "colore" => "Bianco",
        "descrizione" => "Il più selvaggio e animalesco dei cromatici. Vive nei ghiacci eterni.",
        "allineamento" => "Caotico Malvagio",
        "storia" => "I draghi bianchi sopravvivono grazie alla pura forza predatoria e alla brutalità.",
        "url" => "https://i.pinimg.com/736x/c8/f2/fc/c8f2fc93d0661842b77ab9fd58a02d0c.jpg"
    ]
];



public $draghiMetallici = [

    [   
        "id"=>6,
        "colore" => "Oro",
        "descrizione" => "Il più saggio e nobile dei draghi metallici. Custode di antiche conoscenze.",
        "allineamento" => "Legale Buono",
        "storia" => "I draghi dorati servono Bahamut e spesso aiutano i mortali contro il male.",
        "url" => "https://i.pinimg.com/736x/92/22/77/92227770ac3232a1c490c1db7df27b6a.jpg"
    ],

    [   
        "id"=>7,
        "colore" => "Argento",
        "descrizione" => "Protettore degli umani e amante delle civiltà mortali.",
        "allineamento" => "Legale Buono",
        "storia" => "I draghi d’argento vivono spesso sotto forma umana per comprendere meglio i popoli mortali.",
        "url" => "https://i.pinimg.com/1200x/03/b1/f1/03b1f1a439562f43f50a021316498b06.jpg"
    ],

    [   
        "id"=>8,
        "colore" => "Bronzo",
        "descrizione" => "Drago guerriero amante della giustizia e delle battaglie onorevoli.",
        "allineamento" => "Legale Buono",
        "storia" => "I draghi di bronzo combattono spesso contro pirati, tiranni e creature malvagie.",
        "url" => "https://i.pinimg.com/736x/cc/8a/51/cc8a51a24ed681a13edb0377d9da671d.jpg"
    ],

    [   
        "id"=>9,
        "colore" => "Ottone",
        "descrizione" => "Curioso e loquace, ama conversare con chiunque incontri.",
        "allineamento" => "Caotico Buono",
        "storia" => "I draghi d’ottone abitano terre desertiche e cercano continuamente nuove storie da ascoltare.",
        "url" => "https://i.pinimg.com/736x/18/9a/1f/189a1f0021fde0cbe58c28cded36ed93.jpg"
    ],

    [   
        "id"=>10,
        "colore" => "Rame",
        "descrizione" => "Spiritoso e amante degli scherzi. Vive in zone montuose e rocciose.",
        "allineamento" => "Caotico Buono",
        "storia" => "I draghi di rame adorano l’umorismo, gli enigmi e mettere alla prova l’intelligenza dei viaggiatori.",
        "url" => "https://i.pinimg.com/736x/bf/8d/77/bf8d7720cc04b9ed5c76b5f4e04307da.jpg"
    ]
];


    public function general(){
        return view("general",["draghiCromatici" => $this->draghiCromatici,
        "draghiMetallici"=>$this->draghiMetallici]);
    }
    



}


