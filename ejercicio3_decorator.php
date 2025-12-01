<?php

interface PersonajeJuego
{
    public function getDescripcion(): string;
    public function getDanio(): int;
}

// Personajes base
class Guerrero implements PersonajeJuego
{
    public function getDescripcion(): string
    {
        return "Guerrero";
    }

    public function getDanio(): int
    {
        return 10;
    }
}

class Mago implements PersonajeJuego
{
    public function getDescripcion(): string
    {
        return "Mago";
    }

    public function getDanio(): int
    {
        return 6;
    }
}

// -------- DECORATOR BASE --------
abstract class ArmaDecorator implements PersonajeJuego
{
    /** @var PersonajeJuego */
    protected $personaje;  // ❗ SIN TIPADO

    public function __construct(PersonajeJuego $personaje)
    {
        $this->personaje = $personaje;
    }
}

// Decorators concretos
class Espada extends ArmaDecorator
{
    public function getDescripcion(): string
    {
        return $this->personaje->getDescripcion() . " con Espada";
    }

    public function getDanio(): int
    {
        return $this->personaje->getDanio() + 8;
    }
}

class Arco extends ArmaDecorator
{
    public function getDescripcion(): string
    {
        return $this->personaje->getDescripcion() . " con Arco";
    }

    public function getDanio(): int
    {
        return $this->personaje->getDanio() + 5;
    }
}

class EscudoMagico extends ArmaDecorator
{
    public function getDescripcion(): string
    {
        return $this->personaje->getDescripcion() . " con Escudo mágico";
    }

    public function getDanio(): int
    {
        return $this->personaje->getDanio();
    }
}

// -------- DEMO --------
echo "=== Ejercicio 3: Decorator ===\n";

// Guerrero con espada
$guerrero = new Guerrero();
$guerreroConEspada = new Espada($guerrero);

echo $guerreroConEspada->getDescripcion() . " -> Daño: " . $guerreroConEspada->getDanio() . "\n";

// Mago con arco y escudo mágico
$mago      = new Mago();
$magoArco  = new Arco($mago);
$magoFull  = new EscudoMagico($magoArco);

echo $magoFull->getDescripcion() . " -> Daño: " . $magoFull->getDanio() . "\n";
