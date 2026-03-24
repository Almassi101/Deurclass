<?php
class Deur {
    private $opSlot;
    private $deuropening;
    public $deurNaam;

    public function __construct($deurNaam) {
        $this->opSlot = true; 
        $this->deuropening = false; 
        $this->deurNaam = $deurNaam;
    }

    public function sleutelGebruiken($richting) {
        if ($richting == "links") {
            $this->opSlot = false;
            return "Deur is ontgrendeld";
        } else {
            $this->opSlot = true;
            return $this->deurNaam . " is nog op slot";
        }
    }

    public function deurOpenen() {
        if ($this->opSlot) {
            return "Deur is nog op slot en kan niet open";
        }
        $this->deuropening = true;
        return "Deur is geopend!";
    }

    public function doorDeurLopen() {
        if (!$this->opSlot && $this->deuropening) {
            return "Je bent in je huiskamer!";
        } else {
            return "Je stoot tegen de " . $this->deurNaam . "!";
        }
    }
}
