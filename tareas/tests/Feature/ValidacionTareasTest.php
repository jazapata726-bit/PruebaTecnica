<?php

namespace Tests\Feature;

use App\Models\Tarea;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ValidacionTareasTest extends TestCase
{
    use RefreshDatabase;

    private const MENSAJES = [
        'titulo' => 'El título es obligatorio y debe tener entre 3 y 100 caracteres.',
        'descripcion' => 'La descripción no puede superar los 500 caracteres.',
        'prioridad' => 'La prioridad debe ser baja, media o alta.',
        'fecha_limite' => 'La fecha límite debe ser hoy o una fecha futura.',
    ];

    public static function datosInvalidos(): array
    {
        return [
            'título vacío' => ['titulo', '   '],
            'título corto' => ['titulo', 'ab'],
            'título largo' => ['titulo', str_repeat('á', 101)],
            'descripción larga' => ['descripcion', str_repeat('ñ', 501)],
            'prioridad vacía' => ['prioridad', ''],
            'prioridad desconocida' => ['prioridad', 'urgente'],
            'fecha imposible' => ['fecha_limite', '2099-02-30'],
            'formato incorrecto' => ['fecha_limite', 'mañana'],
        ];
    }

    #[DataProvider('datosInvalidos')]
    public function test_rechaza_el_mismo_dato_al_crear_y_al_editar(string $campo, string $valor): void
    {
        $datos = ['titulo' => 'Título válido', 'prioridad' => 'media'];
        $datos[$campo] = $valor;
        $error = [$campo => self::MENSAJES[$campo]];

        $this->from('/tareas/crear')->post('/tareas', $datos)->assertRedirect('/tareas/crear')
            ->assertSessionHasErrors($error);
        $this->assertDatabaseCount('tareas', 0);

        $original = Tarea::create(['titulo' => 'Original', 'prioridad' => 'alta']);
        $this->from("/tareas/{$original->id}/editar")->put("/tareas/{$original->id}", $datos)
            ->assertRedirect("/tareas/{$original->id}/editar")->assertSessionHasErrors($error);
        $this->assertSame('Original', $original->refresh()->titulo);
        $this->assertSame('alta', $original->prioridad);
    }

    public function test_ayer_no_es_valido_y_los_valores_correctos_se_conservan(): void
    {
        $this->from('/tareas/crear')->post('/tareas', [
            'titulo' => 'Escribir el resumen',
            'prioridad' => 'baja',
            'fecha_limite' => today()->subDay()->toDateString(),
        ])->assertSessionHasErrors(['fecha_limite' => self::MENSAJES['fecha_limite']]);

        $this->get('/tareas/crear')->assertOk()->assertSee('Escribir el resumen')
            ->assertSee('value="baja" required checked', false)->assertSee(self::MENSAJES['fecha_limite']);
        $this->assertDatabaseCount('tareas', 0);
    }

    public function test_admite_hoy_manana_y_los_limites_inclusivos(): void
    {
        foreach ([3 => today(), 100 => today()->addDay()] as $longitud => $fecha) {
            $this->post('/tareas', [
                'titulo' => str_repeat('é', $longitud),
                'descripcion' => str_repeat('ñ', 500),
                'prioridad' => 'media',
                'fecha_limite' => $fecha->toDateString(),
            ])->assertSessionHasNoErrors()->assertRedirect(route('tareas.index'));

            $tarea = Tarea::orderByDesc('id')->firstOrFail();
            $this->assertTrue($tarea->fecha_limite->isSameDay($fecha));
            $this->assertSame($longitud, mb_strlen($tarea->titulo));
            $this->assertSame(500, mb_strlen($tarea->descripcion));
        }
    }

    public function test_exige_titulo_y_prioridad_aunque_exista_un_valor_por_defecto(): void
    {
        $this->post('/tareas', [])->assertSessionHasErrors([
            'titulo' => self::MENSAJES['titulo'],
            'prioridad' => self::MENSAJES['prioridad'],
        ]);
        $this->assertDatabaseCount('tareas', 0);
    }

    public function test_arreglos_no_provocan_un_error_al_mostrar_el_formulario(): void
    {
        $datos = array_fill_keys(array_keys(self::MENSAJES), ['no es texto']);
        $this->from('/tareas/crear')->post('/tareas', $datos)->assertSessionHasErrors(self::MENSAJES);

        $formulario = $this->get('/tareas/crear')->assertOk();
        foreach (self::MENSAJES as $mensaje) {
            $formulario->assertSee($mensaje);
        }
        $this->assertDatabaseCount('tareas', 0);
    }
}
