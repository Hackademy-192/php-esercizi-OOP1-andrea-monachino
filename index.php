<?php

// esercizio 1 animal crossing

// creiamo la prima classe
class Animal
{
    // attributi
    public $name;
    public static $counter = 0;

    // funzione costruttore
    public function __construct($new_name)
    {
        $this->name = $new_name;
        self::$counter++;
    }

    // metodi
    public static function Animal_counter()
    {
        echo "Sono stati creati " . self::$counter . " animali! \n";
    }

    public function get_info()
    {
        echo "Mi chiamo $this->name \n";
    }
}

// vertebrato
class Vertebrato extends Animal
{
    public $skeleton;

    public function __construct($new_name, $new_skeleton)
    {
        parent::__construct($new_name);
        $this->skeleton = $new_skeleton;
    }

    public function get_info()
    {
        echo "Mi chiamo $this->name sono un vertebrato in quanto ho $this->skeleton \n";
    }
}

// invertebrato
class Invertebrato extends Animal
{
    public $esoskeleton;

    public function __construct($new_name, $new_esoskeleton)
    {
        parent::__construct($new_name);
        $this->esoskeleton = $new_esoskeleton;
    }

    public function get_info()
    {
        echo "Mi chiamo $this->name, sono un invertebrato, infatti non ho uno scheletro bensi un esoscheletro ed eccolo qui! $this->esoskeleton";
    }
}

// felinide
class Felide extends Vertebrato
{
    public $hiding;

    public function __construct($new_name, $new_skeleton, $new_hiding)
    {
        parent::__construct($new_name, $new_skeleton);
        $this->hiding = $new_hiding;
    }

    public function get_info()
    {
        echo "Mi chiamo $this->name, sono un vertebrato come potete vedere dalla mia $this->skeleton! Sono un felide infatti sono bravissimo a mimetizzarmi tramite $this->hiding \n";
    }
}

// canide
class Canide extends Vertebrato
{
    public $bite;

    public function __construct($new_name, $new_skeleton, $new_bite)
    {
        parent::__construct($new_name, $new_skeleton);
        $this->bite = $new_bite;
    }

    public function get_info()
    {
        echo "Mi chiamo $this->name, sono un vertebrato come potete vedere dalla mia $this->skeleton! Sono un canide ed il mio morso ha una potenza pari a $this->bite! \n";
    }
}

// Mollusco
class Mollusco extends Invertebrato
{
    public $habitat;

    public function __construct($new_name, $new_esoskeleton, $new_habitat)
    {
        parent::__construct($new_name, $new_esoskeleton);
        $this->habitat = $new_habitat;
    }

    public function get_info()
    {
        echo "Mi chiamo $this->name, sono un invertebrato ed ho un bel esoscheletro fatto di $this->esoskeleton! Il mio habitat naturale è $this->habitat! \n";
    }
}

// anellide (???)
class Anellide extends Invertebrato
{
    public $rings;

    public function __construct($new_name, $new_esoskeleton, $new_rings)
    {
        parent::__construct($new_name, $new_esoskeleton);
        $this->rings = $new_rings;
    }

    public function get_info()
    {
        echo "Mi chiamo $this->name, sono un invertebrato ed ho un bel esoscheletro fatto di $this->esoskeleton! Sono un Anellide il cui corpo è composto da $this->rings anelli! \n";
    }
}

// gatto
class Cat extends Felide
{
    public $race;

    public function __construct($new_name, $new_skeleton, $new_hiding, $new_race)
    {
        parent::__construct($new_name, $new_skeleton, $new_hiding);
        $this->race = $new_race;
    }

    public function get_info()
    {
        echo "Mi chiamo $this->name. Sono un gatto di razza $this->race e faccio parte della famiglia dei vertebrati perché ho $this->skeleton. Mi piace nascondermi nei $this->hiding \n";
    }

    public function get_owner($owner_name)
    {
        if ($owner_name) {
            echo "Sono un gatto domestico ed il nome del mio padrone è $owner_name! \n";
        } else {
            echo "Sono un gatto randagio e non ho padroni! \n";
        }
    }
}

// cane
class Dog extends Canide
{
    public $race;

    public function __construct($new_name, $new_skeleton, $new_bite, $new_race)
    {
        parent::__construct($new_name, $new_skeleton, $new_bite);
        $this->race = $new_race;
    }

    public function get_info()
    {
        echo "Mi chiamo $this->name. Sono un cane di razza $this->race e faccio parte della famiglia dei vertebrati perché ho $this->skeleton. La potenza del mio morso è pari a $this->bite! \n";
    }

    public function get_owner($owner_name)
    {
        if ($owner_name) {
            echo "Sono un cane domestico ed il nome del mio padrone è $owner_name! \n";
        } else {
            echo "Sono un cane randagio e non ho padroni! \n";
        }
    }
}

// polipo
class Octopus extends Mollusco
{
    public $race;

    public function __construct($new_name, $new_esoskeleton, $new_habitat, $new_race)
    {
        parent::__construct($new_name, $new_esoskeleton, $new_habitat);
        $this->race = $new_race;
    }

    public function get_info()
    {
        echo "Mi chiamo $this->name. Sono un polipo di razza $this->race e faccio parte della famiglia dei molluschi. Sono un invertebrato perché ho $this->esoskeleton. Il mio habitat naturale è $this->habitat! \n";
    }

    public function get_owner($owner_name)
    {
        if ($owner_name) {
            echo "Sono un polipo che vive nell'acquario di $owner_name! \n";
        } else {
            echo "Sono un polipo selvatico! \n";
        }
    }
}

// lombrico
class Earthworm extends Anellide
{
    public $race;

    public function __construct($new_name, $new_esoskeleton, $new_rings, $new_race)
    {
        parent::__construct($new_name, $new_esoskeleton, $new_rings);
        $this->race = $new_race;
    }

    public function get_info()
    {
        echo "Mi chiamo $this->name. Sono un lombrico di razza $this->race. Faccio parte della famiglia degli invertebrati perché ho $this->esoskeleton. Sono un Anellide il cui corpo è composto da $this->rings anelli! \n";
    }

    public function get_owner($owner_name)
    {
        if ($owner_name) {
            echo "Sono un lombrico che vive nella teca di $owner_name! \n";
        } else {
            echo "Sono un lombrico che vive nel parco! \n";
        }
    }
}

// scriviamo gli animali
// cane
$danko = new Dog("Danko", "una spina dorsale", "1N", "meticcia");
$danko->get_info();
$danko->get_owner("Andrea");

// gatto
$giulio = new Cat("Giulio", "una spina dorsale", "cassonetti", "Sphynx");
$giulio->get_info();
$giulio->get_owner(false);

// polipo
$paul = new Octopus("Paul", "un corpo molle", "l'acquario", "Moscardino");
$paul->get_info();
$paul->get_owner("Francesco");

// lombrico
$giovanni = new Earthworm("Giovanni", "il liquido all'interno del corpo", "170", "centopiedi");
$giovanni->get_info();
$giovanni->get_owner(null);

// contiamo gli animali che abbiamo creato
Animal::Animal_counter();
