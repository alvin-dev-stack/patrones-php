<?php

interface OutputStrategy
{
    public function mostrar(string $mensaje): void;
}

class ConsoleOutput implements OutputStrategy
{
    public function mostrar(string $mensaje): void
    {
        echo "[CONSOLE] $mensaje\n";
    }
}

class JsonOutput implements OutputStrategy
{
    public function mostrar(string $mensaje): void
    {
        echo "[JSON] " . json_encode(['mensaje' => $mensaje], JSON_UNESCAPED_UNICODE) . "\n";
    }
}

class TxtOutput implements OutputStrategy
{
    /** @var string */
    private $filename;  // ❗ sin tipado

    public function __construct(string $filename = 'salida.txt')
    {
        $this->filename = $filename;
    }

    public function mostrar(string $mensaje): void
    {
        file_put_contents($this->filename, $mensaje . PHP_EOL, FILE_APPEND);
        echo "[TXT] Mensaje guardado en archivo {$this->filename}\n";
    }
}

// Contexto
class Mensajero
{
    /** @var OutputStrategy */
    private $strategy;  // ❗ sin tipado

    public function __construct(OutputStrategy $strategy)
    {
        $this->strategy = $strategy;
    }

    public function setStrategy(OutputStrategy $strategy): void
    {
        $this->strategy = $strategy;
    }

    public function enviar(string $mensaje): void
    {
        $this->strategy->mostrar($mensaje);
    }
}

// -------- DEMO --------
echo "=== Ejercicio 4: Strategy ===\n";

$mensaje = "Hola desde Strategy Pattern";

$mensajero = new Mensajero(new ConsoleOutput());
$mensajero->enviar($mensaje);

$mensajero->setStrategy(new JsonOutput());
$mensajero->enviar($mensaje);

$mensajero->setStrategy(new TxtOutput('mensajes.txt'));
$mensajero->enviar($mensaje);

echo "Revisa el archivo 'mensajes.txt' para ver el contenido en TXT.\n";
