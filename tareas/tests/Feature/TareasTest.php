<?php

namespace Tests\Feature;

use App\Models\Tarea;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TareasTest extends TestCase
{
    use RefreshDatabase;

    public function test_lista_vacia_y_formulario_de_creacion(): void
    {
        $this->get('/')->assertRedirect('/tareas');
        $this->get('/tareas')->assertOk()->assertSee('Mis Tareas')
            ->assertSee('No tienes tareas todavía')->assertSee(route('tareas.create'));

        $this->get('/tareas/crear')->assertOk()->assertViewIs('tareas.create')
            ->assertSee('value="media" required checked', false)
            ->assertSee(route('tareas.store'));
    }

    public function test_valores_por_defecto_de_la_tabla(): void
    {
        $tarea = Tarea::create(['titulo' => 'Sin datos opcionales'])->refresh();

        $this->assertSame('media', $tarea->prioridad);
        $this->assertFalse($tarea->completada);
        $this->assertNull($tarea->fecha_limite);
        $this->assertNull($tarea->descripcion);
    }

    public function test_crea_una_tarea_e_ignora_campos_no_permitidos(): void
    {
        $this->post('/tareas', [
            'titulo' => '  Preparar el informe  ',
            'prioridad' => 'alta',
            'completada' => true,
            'id' => 350,
        ])->assertRedirect(route('tareas.index'))
            ->assertSessionHas('success', 'Tarea creada correctamente.');

        $this->assertDatabaseCount('tareas', 1);
        $this->assertDatabaseHas('tareas', [
            'titulo' => 'Preparar el informe',
            'prioridad' => 'alta',
            'completada' => false,
        ]);
        $this->assertDatabaseMissing('tareas', ['id' => 350]);

        $this->get('/tareas')->assertSee('Tarea creada correctamente.')->assertSee('Sin fecha límite');
        $this->get('/tareas')->assertDontSee('Tarea creada correctamente.');
    }

    public function test_muestra_primero_las_mas_recientes_y_escapa_el_contenido(): void
    {
        $reciente = Tarea::create(['titulo' => 'Tarea reciente', 'prioridad' => 'baja']);
        $anterior = Tarea::create([
            'titulo' => 'Tarea anterior',
            'descripcion' => '<script>alert(1)</script>',
            'prioridad' => 'alta',
        ]);
        $anterior->created_at = now()->subDay();
        $anterior->save();

        $this->get('/tareas')->assertOk()->assertViewIs('tareas.index')
            ->assertSeeInOrder(['Tarea reciente', 'Tarea anterior'])
            ->assertSee('prioridad baja')->assertSee('prioridad alta')
            ->assertSee('<script>alert(1)</script>')->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee(route('tareas.edit', $reciente->id))
            ->assertSee(route('tareas.toggle', $reciente->id))->assertSee('data-eliminar');
    }

    public function test_edita_los_datos_y_conserva_el_estado(): void
    {
        $tarea = Tarea::create([
            'titulo' => 'Leer el documento', 'prioridad' => 'alta',
            'descripcion' => 'Capítulo uno', 'completada' => true, 'fecha_limite' => today(),
        ]);

        $this->get("/tareas/{$tarea->id}/editar")->assertOk()->assertViewIs('tareas.edit')
            ->assertSee('Leer el documento')->assertSee('Capítulo uno')
            ->assertSee('value="alta" required checked', false)
            ->assertSee('value="'.today()->toDateString().'"', false);

        $this->put("/tareas/{$tarea->id}", [
            'titulo' => 'Revisar el documento', 'prioridad' => 'baja',
            'descripcion' => '', 'fecha_limite' => '', 'completada' => false,
        ])->assertRedirect(route('tareas.index'))
            ->assertSessionHas('success', 'Tarea actualizada correctamente.');

        $tarea->refresh();
        $this->assertSame('Revisar el documento', $tarea->titulo);
        $this->assertSame('baja', $tarea->prioridad);
        $this->assertNull($tarea->descripcion);
        $this->assertNull($tarea->fecha_limite);
        $this->assertTrue($tarea->completada);
    }

    public function test_marca_y_desmarca_sin_mensaje(): void
    {
        $tarea = Tarea::create(['titulo' => 'Pagar recibo']);

        foreach ([true, false] as $estado) {
            $this->patch("/tareas/{$tarea->id}/toggle")
                ->assertRedirect(route('tareas.index'))->assertSessionMissing('success');

            $this->assertSame($estado, $tarea->refresh()->completada);
            $lista = $this->get('/tareas')->assertOk();
            if ($estado) {
                $lista->assertSee('tarea hecha')->assertSee('Desmarcar como completada');
            } else {
                $lista->assertDontSee('tarea hecha')->assertSee('Marcar como completada');
            }
        }
    }

    public function test_elimina_solo_la_tarea_elegida(): void
    {
        $primera = Tarea::create(['titulo' => 'Entregar informe']);
        $segunda = Tarea::create(['titulo' => 'Preparar reunión']);

        $this->delete("/tareas/{$primera->id}")->assertRedirect(route('tareas.index'))
            ->assertSessionHas('success', 'Tarea eliminada.');

        $this->assertModelMissing($primera);
        $this->assertModelExists($segunda);
    }

    public function test_una_tarea_inexistente_devuelve_404(): void
    {
        $this->get('/tareas/900/editar')->assertNotFound();
        $this->put('/tareas/900', ['titulo' => 'Prueba', 'prioridad' => 'alta'])->assertNotFound();
        $this->patch('/tareas/900/toggle')->assertNotFound();
        $this->delete('/tareas/900')->assertNotFound();
    }
}
