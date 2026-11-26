<?php

// classe personaggio
class Character
{
    public $name;
    public $alignment;
    public $hp;

    public function __construct($new_name, $new_alignement, $new_hp)
    {
        $this->name = $new_name;
        $this->alignment = $new_alignement;
        $this->hp = $new_hp;
    }
}

// classe guerriero
class Warrior extends Character
{
    public $weapon;

    public function __construct($new_name, $new_alignement, $new_hp, $new_weapon)
    {
        parent::__construct($new_name, $new_alignement, $new_hp);
        $this->weapon = $new_weapon;
    }

    public function attack($weapon_dice)
    {
        $damage = rand(1, $weapon_dice);
        echo "$this->name ha fatto con $this->weapon: $damage danni! \n";
    }

    public function round_attack($n, $weapon_dice)
    {
        for ($i = 1; $i <= $n; $i++) {
            $this->attack($weapon_dice);
        }
    }
}

// classe mago
class Wizard extends Character
{
    public $magic;

    public function __construct($new_name, $new_alignement, $new_hp, $new_magic)
    {
        parent::__construct($new_name, $new_alignement, $new_hp);
        $this->magic = $new_magic;
    }

    public function attack($magic_dice)
    {
        $damage = rand(1, $magic_dice);
        echo "$this->name ha fatto con $this->magic: $damage danni! \n";
    }

    public function round_attack($n, $magic_dice)
    {
        for ($i = 1; $i <= $n; $i++) {
            $this->attack($magic_dice);
        }
    }
}

// classe ladro
class Rogue extends Character
{
    public $weapon;

    public function __construct($new_name, $new_alignement, $new_hp, $new_weapon)
    {
        parent::__construct($new_name, $new_alignement, $new_hp);
        $this->weapon = $new_weapon;
    }

    public function attack($weapon_dice)
    {
        $damage = rand(1, $weapon_dice);
        echo "$this->name ha fatto con $this->weapon: $damage danni! \n";
    }

    public function round_attack($n, $weapon_dice)
    {
        for ($i = 1; $i <= $n; $i++) {
            $this->attack($weapon_dice);
        }
    }
}

// classe stregone
class Warlock extends Character
{
    public $magic;

    public function __construct($new_name, $new_alignement, $new_hp, $new_magic)
    {
        parent::__construct($new_name, $new_alignement, $new_hp);
        $this->magic = $new_magic;
    }

    public function attack($magic_dice)
    {
        $damage = rand(1, $magic_dice);
        echo "$this->name ha fatto con $this->magic: $damage danni! \n";
    }

    public function round_attack($n, $magic_dice)
    {
        for ($i = 1; $i <= $n; $i++) {
            $this->attack($magic_dice);
        }
    }
}

// guerriero
$garrosh = new Warrior("Garrosh", "C", "150", "Ascia");
$garrosh->round_attack(3, 10);

// mago
$jaina = new Wizard("Jaina", "L", "70", "Bastone");
$jaina->round_attack(2, 18);

// ladro
$valeera = new Rogue("Valeera", "N", "80", "Pugnale");
$valeera->round_attack(5, 15);

// Stregone
$chogall = new Warlock("Cho'Gall", "C", "100", "Bacchetta");
$chogall->round_attack(4, 12);
