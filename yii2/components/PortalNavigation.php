<?php

declare(strict_types=1);

namespace app\components;

final class PortalNavigation
{
    /**
     * @var array<string, array{
     *     label: string,
     *     topRoute: array<string, string>,
     *     items: array<int, array{label: string, path: string, url: array<string, string>}>
     * }>
     */
    private const SECTIONS = [
        'inicio' => [
            'label' => 'Inicio',
            'topRoute' => ['/site/index', 'section' => 'inicio'],
            'items' => [
                ['label' => 'Enlaces', 'path' => 'site/links', 'url' => ['/site/links']],
            ],
        ],
        'matriculas' => [
            'label' => 'Matrículas',
            'topRoute' => ['/site/index', 'section' => 'matriculas'],
            'items' => [
                [
                    'label' => 'Carrera',
                    'path' => 'enrollment/regulares-carrera-sexo',
                    'url' => ['/enrollment/regulares-carrera-sexo'],
                ],
                [
                    'label' => 'Por Departamentos',
                    'path' => 'reports/matriculados-por-departamentos',
                    'url' => ['/reports/matriculados-por-departamentos'],
                ],
                [
                    'label' => 'Por Provincias',
                    'path' => 'enrollment/por-provincias',
                    'url' => ['/enrollment/por-provincias'],
                ],
                [
                    'label' => 'Por Tipo Colegio',
                    'path' => 'enrollment/fiscal-particular',
                    'url' => ['/enrollment/fiscal-particular'],
                ],
                [
                    'label' => 'Matriculados Titulados',
                    'path' => 'enrollment/matriculados-titulados',
                    'url' => ['/enrollment/matriculados-titulados'],
                ],
            ],
        ],
        'programacion' => [
            'label' => 'Programación',
            'topRoute' => ['/site/index', 'section' => 'programacion'],
            'items' => [
                [
                    'label' => 'Historico Programaciones',
                    'path' => 'programming/historico',
                    'url' => ['/programming/historico'],
                ],
                [
                    'label' => 'Hist. Programaciones Facultad',
                    'path' => 'programming/matriciales',
                    'url' => ['/programming/matriciales'],
                ],
            ],
        ],
        'calificacion' => [
            'label' => 'Calificación',
            'topRoute' => ['/site/index', 'section' => 'calificacion'],
            'items' => [
                [
                    'label' => 'Apr. Rep. Aban. Doc. Materia',
                    'path' => 'course-reports/aprobados-reprobados',
                    'url' => ['/course-reports/aprobados-reprobados'],
                ],
                [
                    'label' => 'Repitentes por Materia',
                    'path' => 'course-reports/repitentes',
                    'url' => ['/course-reports/repitentes'],
                ],
                [
                    'label' => 'Promedios',
                    'path' => 'course-reports/promedios',
                    'url' => ['/course-reports/promedios'],
                ],
            ],
        ],
        'nuevos' => [
            'label' => 'Nuevos',
            'topRoute' => ['/site/index', 'section' => 'nuevos'],
            'items' => [
                [
                    'label' => 'Facultad',
                    'path' => 'reports/nuevos-facultad',
                    'url' => ['/reports/nuevos-facultad'],
                ],
                [
                    'label' => 'Carrera',
                    'path' => 'admissions/nuevos',
                    'url' => ['/admissions/nuevos'],
                ],
            ],
        ],
        'admision' => [
            'label' => 'Admisión',
            'topRoute' => ['/site/index', 'section' => 'admision'],
            'items' => [
                [
                    'label' => 'Matriculados',
                    'path' => 'admissions/postulantes',
                    'url' => ['/admissions/postulantes'],
                ],
            ],
        ],
        'titulados' => [
            'label' => 'Titulados',
            'topRoute' => ['/site/index', 'section' => 'titulados'],
            'items' => [
                [
                    'label' => 'Egresados - Titulados',
                    'path' => 'graduation/egresados-titulados',
                    'url' => ['/graduation/egresados-titulados'],
                ],
                [
                    'label' => 'Por Modalidad de Egreso',
                    'path' => 'graduation/titulados-por-modalidad',
                    'url' => ['/graduation/titulados-por-modalidad'],
                ],
                [
                    'label' => 'Seguimiento',
                    'path' => 'graduation/seguimiento-titulados',
                    'url' => ['/graduation/seguimiento-titulados'],
                ],
            ],
        ],
        'mercosur' => [
            'label' => 'MERCOSUR',
            'topRoute' => ['/site/index', 'section' => 'mercosur'],
            'items' => [
                [
                    'label' => 'Eficacia',
                    'path' => 'mercosur/eficacia',
                    'url' => ['/mercosur/eficacia'],
                ],
                [
                    'label' => 'Relacion Docente/estudiante',
                    'path' => 'mercosur/relacion-docente-estudiante',
                    'url' => ['/mercosur/relacion-docente-estudiante'],
                ],
                [
                    'label' => 'Rel. Nuevos y Titulados',
                    'path' => 'mercosur/relacion-nuevos-titulados',
                    'url' => ['/mercosur/relacion-nuevos-titulados'],
                ],
                [
                    'label' => 'Rel. Docentes T.C y Titulados',
                    'path' => 'mercosur/docentes-tiempo-completo',
                    'url' => ['/mercosur/docentes-tiempo-completo'],
                ],
                [
                    'label' => 'Apr. Rep. Aban. Materia',
                    'path' => 'mercosur/aprobados-materias',
                    'url' => ['/mercosur/aprobados-materias'],
                ],
                [
                    'label' => 'Mat. Departamentos',
                    'path' => 'reports/matriculados-por-departamentos',
                    'url' => ['/reports/matriculados-por-departamentos', 'section' => 'mercosur'],
                ],
                [
                    'label' => 'Mat. Fiscal Particular',
                    'path' => 'enrollment/fiscal-particular',
                    'url' => ['/enrollment/fiscal-particular', 'section' => 'mercosur'],
                ],
            ],
        ],
    ];

    /** @var array<string, string> */
    private const ROUTE_SECTIONS = [
        'site/index' => 'inicio',
        'site/links' => 'inicio',
        'enrollment/regulares-carrera-sexo' => 'matriculas',
        'enrollment/por-provincias' => 'matriculas',
        'enrollment/fiscal-particular' => 'matriculas',
        'enrollment/matriculados-titulados' => 'matriculas',
        'reports/matriculados-por-departamentos' => 'matriculas',
        'programming/historico' => 'programacion',
        'programming/matriciales' => 'programacion',
        'course-reports/aprobados-reprobados' => 'calificacion',
        'course-reports/repitentes' => 'calificacion',
        'course-reports/promedios' => 'calificacion',
        'reports/nuevos-facultad' => 'nuevos',
        'reports/nuevos-por-carrera' => 'nuevos',
        'admissions/nuevos' => 'nuevos',
        'admissions/postulantes' => 'admision',
        'reports/titulados-carreras' => 'titulados',
        'graduation/egresados-titulados' => 'titulados',
        'graduation/titulados-por-modalidad' => 'titulados',
        'graduation/seguimiento-titulados' => 'titulados',
        'mercosur/eficacia' => 'mercosur',
        'mercosur/relacion-docente-estudiante' => 'mercosur',
        'mercosur/relacion-nuevos-titulados' => 'mercosur',
        'mercosur/docentes-tiempo-completo' => 'mercosur',
        'mercosur/aprobados-materias' => 'mercosur',
    ];

    /**
     * @return array<string, array{
     *     label: string,
     *     topRoute: array<string, string>,
     *     items: array<int, array{label: string, path: string, url: array<string, string>}>
     * }>
     */
    public static function sections(): array
    {
        return self::SECTIONS;
    }

    public static function resolveSection(string $route, mixed $requestedSection = null): string
    {
        if (is_string($requestedSection) && isset(self::SECTIONS[$requestedSection])) {
            return $requestedSection;
        }

        return self::ROUTE_SECTIONS[$route] ?? 'inicio';
    }

    /**
     * @return array<int, array{label: string, url: string}>
     */
    public static function legacyLinks(): array
    {
        return [
            ['label' => 'Administración Central', 'url' => 'http://usfx.info'],
            ['label' => 'Vicerrectorado', 'url' => 'http://vicerrectorado.usfx.info'],
            [
                'label' => 'Departamento de Planificación Académica',
                'url' => 'http://200.87.9.35/academica',
            ],
            ['label' => 'Departamento de Títulos', 'url' => 'http://200.87.9.35/pagtitulos'],
            ['label' => 'Departamento de Servicios Académicos', 'url' => 'http://www.usfx.info/dsa/'],
            ['label' => 'Instituto Nacional de Cancerología', 'url' => 'http://www.usfx.info/cancerologia/'],
            [
                'label' => 'Extensión Universitaria',
                'url' => 'http://www.usfx.info/extension/index.html',
            ],
            ['label' => 'Hospital Universitario', 'url' => 'http://hospitaluni.net'],
            [
                'label' => 'PSCU-Proyecto Sucre Ciudad Universitaria',
                'url' => 'http://www.pscu.edu.bo/',
            ],
        ];
    }
}
