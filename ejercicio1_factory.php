<?php

interface Personaje
{
    public function atacar(): void;
    public function mover(): void;
    public function getNombre(): string;
}

class Esqueleto implements Personaje
{
    public function atacar(): void
    {
        echo "Esqueleto ataca con flechas débiles 🏹\n";
    }

    public function mover(): void
    {
        echo "Esqueleto se mueve lento 🐢\n";
    }

    public function getNombre(): string
    {
        return "Esqueleto";
    }
}

class Zombi implements Personaje
{
    public function atacar(): void
    {
        echo "Zombi muerde con alto daño 🧟‍♂️\n";
    }

    public function mover(): void
    {
        echo "Zombi se mueve de forma irregular pero rápida 🏃‍♂️\n";
    }

    public function getNombre(): string
    {
        return "Zombi";
    }
}

// -------- FACTORY --------
class PersonajeFactory
{
    public static function crearPorNivel(string $nivel): Personaje
    {
        switch (strtolower($nivel)) {
            case 'facil':
                return new Esqueleto();
            case 'dificil':
                return new Zombi();
            default:
                throw new InvalidArgumentException("Nivel no soportado: $nivel");
        }
    }
}

// -------- PROGRAMA PRINCIPAL CON MENÚ --------
echo "=== Ejercicio 1: Factory Pattern ===\n\n";
echo "Selecciona el nivel de dificultad:\n";
echo "  1) Fácil\n";
echo "  2) Difícil\n";
echo "Escribe 'facil' o 'dificil', o 1 / 2: ";

$input = trim(fgets(STDIN)); // leer desde consola

// Normalizar entrada
if ($input === '1') {
    $nivel = 'facil';
} elseif ($input === '2') {
    $nivel = 'dificil';
} else {
    $nivel = strtolower($input);
}

try {
    $personaje = PersonajeFactory::crearPorNivel($nivel);

    echo "\nSe ha creado el personaje para nivel '$nivel': " . $personaje->getNombre() . "\n\n";
    echo "Acciones del personaje:\n";
    $personaje->atacar();
    $personaje->mover();
} catch (InvalidArgumentException $e) {
    echo "\nError: " . $e->getMessage() . "\n";
    echo "Valores válidos: 'facil', 'dificil', 1 o 2.\n";
}
