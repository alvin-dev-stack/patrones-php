<?php

// Interfaz esperada por Windows 10
interface ArchivoWindows10
{
    public function abrirEnWin10(): void;
}

// Clases "legado" (Windows 7) con su propia forma de abrir
class WordWin7
{
    public function abrirEnWin7(): void
    {
        echo "Abriendo documento de Word versión Windows 7...\n";
    }
}

class ExcelWin7
{
    public function abrirEnWin7(): void
    {
        echo "Abriendo hoja de Excel versión Windows 7...\n";
    }
}

class PowerPointWin7
{
    public function abrirEnWin7(): void
    {
        echo "Abriendo presentación de PowerPoint versión Windows 7...\n";
    }
}

// -------- ADAPTERS --------
class WordAdapter implements ArchivoWindows10
{
    /** @var WordWin7 */
    private $wordWin7;

    public function __construct(WordWin7 $wordWin7)
    {
        $this->wordWin7 = $wordWin7;
    }

    public function abrirEnWin10(): void
    {
        echo "[ADAPTER] Convirtiendo formato Word Win7 a compatible con Win10...\n";
        $this->wordWin7->abrirEnWin7();
        echo "Archivo Word abierto en Windows 10 ✅\n\n";
    }
}

class ExcelAdapter implements ArchivoWindows10
{
    /** @var ExcelWin7 */
    private $excelWin7;

    public function __construct(ExcelWin7 $excelWin7)
    {
        $this->excelWin7 = $excelWin7;
    }

    public function abrirEnWin10(): void
    {
        echo "[ADAPTER] Convirtiendo formato Excel Win7 a compatible con Win10...\n";
        $this->excelWin7->abrirEnWin7();
        echo "Archivo Excel abierto en Windows 10 ✅\n\n";
    }
}

class PowerPointAdapter implements ArchivoWindows10
{
    /** @var PowerPointWin7 */
    private $pptWin7;

    public function __construct(PowerPointWin7 $pptWin7)
    {
        $this->pptWin7 = $pptWin7;
    }

    public function abrirEnWin10(): void
    {
        echo "[ADAPTER] Convirtiendo formato PowerPoint Win7 a compatible con Win10...\n";
        $this->pptWin7->abrirEnWin7();
        echo "Archivo PowerPoint abierto en Windows 10 ✅\n\n";
    }
}

// Cliente Windows 10
class Windows10
{
    public function abrirArchivo(ArchivoWindows10 $archivo): void
    {
        $archivo->abrirEnWin10();
    }
}

// -------- DEMO --------
echo "=== Ejercicio 2: Adapter ===\n";

$win10 = new Windows10();

// Archivos antiguos
$word7  = new WordWin7();
$excel7 = new ExcelWin7();
$ppt7   = new PowerPointWin7();

// Adaptadores
$win10->abrirArchivo(new WordAdapter($word7));
$win10->abrirArchivo(new ExcelAdapter($excel7));
$win10->abrirArchivo(new PowerPointAdapter($ppt7));
