<?php
// ============================================================
// MODEL — Libro
// ============================================================
// REGLA DE ORO: Este archivo NO genera HTML, NO hace echo,
// NO conoce $_GET ni $_POST.
// Su único trabajo: gestionar los datos de los libros.
// ============================================================

class Libro
{
    // TODO 11: Define el array estático $catalogo con al menos 5 libros.
    // Cada libro debe tener estas claves:
    //   'id'          → entero único
    //   'titulo'      → string
    //   'autor'       → string
    //   'genero'      → string  (ej: 'Novela', 'Ciencia', 'Historia', 'Tecnología')
    //   'anio'        → entero
    //   'precio'      → entero (en pesos colombianos)
    //   'descripcion' → string
    //   'color'       → string hex (ej: '#16a085') — para el estilo de la tarjeta
    //
    // Sugerencias de libros:
    //   Cien años de soledad (García Márquez), Cosmos (Sagan),
    //   Sapiens (Harari), Clean Code (Martin), El principito (Saint-Exupéry)
    private static array $catalogo = [
       
    [  'id' => 1,
        'titulo' => 'Cien años de soledad',
        'autor' => 'Garcia Marquez',
        'genero' => 'Novela',
        'anio' => 1967,
        'precio' => 50000,
        'descripcion' => 'Libro de novela de la autora colombiana',
        'color' => '#16a085',
    ],

    [
        'id' => 2,
        'titulo' => 'Cosmos',
        'autor' => 'Sagan',
        'genero' => 'Ciencia',
        'anio' => 1980,
        'precio' => 60000,
        'descripcion' => 'Libro de ciencia',
        'color' => '#16a085',
    ],

    [
        'id' => 3,
        'titulo' => 'Sapiens',
        'autor' => 'Harari',
        'genero' => 'Historia',
        'anio' => 2010,
        'precio' => 70000,
        'descripcion' => 'Libro de historia',
        'color' => '#16a085',
    ],

    [
        'id' => 4,
        'titulo' => 'Clean Code',
        'autor' => 'Martin',
        'genero' => 'Tecnologia',
        'anio' => 2000,
        'precio' => 80000,
        'descripcion' => 'Libro de programación',
        'color' => '#16a085',
    ],
    [
        'id' => 5,
        'titulo' => 'El principito',           
        'autor' => 'Saint-Exupery',                      
        'genero' => 'Historia',
        'anio' => 2000,
        'precio' => 90000,
        'descripcion' => 'Libro de historia de la autora estadounidense',
        'color' => '#16a085',
    ]
];

    // TODO 12: Implementa todos() — retorna todo el array $catalogo
    public static function todos(): array
    {
        // tu código aquí
        return self::$catalogo;
    }

    // TODO 13: Implementa buscar($id) — retorna el libro con ese id,
    //          o null si no existe.
    //          Recorre $catalogo con foreach y compara $libro['id'] === $id
    public static function buscar(int $id): ?array
    {
        // tu código aquí
        foreach (self::$catalogo as $libro) {
            if ($libro['id'] === $id) {
                return $libro;
            }
        }
        return null;
    }

    // TODO 14: Implementa porGenero($genero) — retorna solo los libros
    //          cuyo 'genero' coincida con $genero.
    //          Pista: array_filter() + array_values()
    public static function porGenero(string $genero): array
    {
        // tu código aquí
        return array_values(array_filter(self::$catalogo, function($libro) use ($genero) {
        return $libro['genero'] === $genero;
    }));
    }

    // TODO 15: Implementa generos() — retorna la lista de géneros únicos.
    //          Pista: array_unique() + array_column()
    public static function generos(): array
    {
        // tu código aquí
        return array_unique(array_column(self::$catalogo, 'genero'));
    }

    // Helper: formatea precio como "$ 45.000"
    public static function formatearPrecio(int $precio): string
    {
        return '$ ' . number_format($precio, 0, ',', '.');
    }
}
