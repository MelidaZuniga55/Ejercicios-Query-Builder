<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Pedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsultasController extends Controller
{
    /**
     * 1. Insertar registros en usuarios y pedidos
     */
    public function insertarRegistros()
    {
        // Limpiar datos anteriores para evitar duplicados
        if (Usuario::exists()) {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            Pedido::truncate();
            Usuario::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        // Crear usuarios CON CREATE (para timestamps automáticos)
        $usuarios = [
            ['nombre' => 'Roberto García', 'correo' => 'roberto@email.com', 'telefono' => '1234-5678'],
            ['nombre' => 'María Rodríguez', 'correo' => 'maria@email.com', 'telefono' => '2345-6789'],
            ['nombre' => 'Carlos López', 'correo' => 'carlos@email.com', 'telefono' => '3456-7890'],
            ['nombre' => 'Rosa Martínez', 'correo' => 'rosa@email.com', 'telefono' => '4567-8901'],
            ['nombre' => 'Juan Pérez', 'correo' => 'juan@email.com', 'telefono' => '5678-9012'],
        ];

        foreach ($usuarios as $usuario) {
            Usuario::create($usuario);  
        }

        // Crear pedidos CON CREATE (para timestamps automáticos)
        $pedidos = [
            ['id_usuario' => 1, 'producto' => 'Laptop', 'cantidad' => 1, 'total' => 1200.00],
            ['id_usuario' => 1, 'producto' => 'Mouse', 'cantidad' => 2, 'total' => 50.00],
            ['id_usuario' => 2, 'producto' => 'Tablet', 'cantidad' => 1, 'total' => 300.00],
            ['id_usuario' => 2, 'producto' => 'Teclado', 'cantidad' => 1, 'total' => 150.00],
            ['id_usuario' => 3, 'producto' => 'Monitor', 'cantidad' => 1, 'total' => 450.00],
            ['id_usuario' => 4, 'producto' => 'Smartphone', 'cantidad' => 1, 'total' => 800.00],
            ['id_usuario' => 5, 'producto' => 'Auriculares', 'cantidad' => 3, 'total' => 120.00],
            ['id_usuario' => 5, 'producto' => 'Cargador', 'cantidad' => 2, 'total' => 80.00],
        ];

        foreach ($pedidos as $pedido) {
            Pedido::create($pedido);  
        }

        return response()->json([
            'message' => 'Registros insertados correctamente',
            'usuarios_insertados' => count($usuarios),
            'pedidos_insertados' => count($pedidos)
        ]);
    }

    /**
     * 2. Recupera todos los pedidos asociados al usuario con ID 2 (QUERY BUILDER)
     */
    public function pedidosUsuario2()
    {
        $pedidos = DB::table('pedidos')
            ->where('id_usuario', 2)
            ->get();

        return response()->json($pedidos);
    }

    /**
     * 3. Obtiene pedidos junto con nombre y correo de los usuarios (QUERY BUILDER)
     */
    public function pedidosConUsuarios()
    {
        $pedidos = DB::table('pedidos')
            ->join('usuarios', 'pedidos.id_usuario', '=', 'usuarios.id')
            ->select('pedidos.*', 'usuarios.nombre', 'usuarios.correo')
            ->get();

        return response()->json($pedidos);
    }

    /**
     * 4. Recupera todos los pedidos cuyo total esté entre $100 y $250 (ORM)
     */
    public function pedidosRango100a250()
    {
        $pedidos = Pedido::whereBetween('total', [100, 250])->get();
        return response()->json($pedidos);
    }

    /**
     * 5. Encuentra usuarios cuyos nombres comienzan con "R" (QUERY BUILDER)
     */
    public function usuariosNombreR()
    {
        $usuarios = DB::table('usuarios')
            ->where('nombre', 'LIKE', 'R%')
            ->get();

        return response()->json($usuarios);
    }

    /**
     * 6. Cuenta los pedidos del usuario con ID 5 (QUERY BUILDER)
     */
    public function totalPedidosUsuario5()
    {
        $total = DB::table('pedidos')
            ->where('id_usuario', 5)
            ->count();

        return response()->json(['total_pedidos_usuario_5' => $total]);
    }

    /**
     * 7. Recupera pedidos con usuario, ordenados descendentemente por total (ORM)
     */
    public function pedidosConUsuariosOrdenados()
    {
        $pedidos = Pedido::with('usuario')
            ->orderByDesc('total')
            ->get();

        return response()->json($pedidos);
    }

    /**
     * 8. Suma total de todos los pedidos (QUERY BUILDER)
     */
    public function sumaTotalPedidos()
    {
        $suma = DB::table('pedidos')->sum('total');

        return response()->json(['suma_total_pedidos' => $suma]);
    }

    /**
     * 9. Pedido más económico con el nombre del usuario (QUERY BUILDER)
     */
    public function pedidoMasEconomico()
    {
        $pedido = DB::table('pedidos')
            ->join('usuarios', 'pedidos.id_usuario', '=', 'usuarios.id')
            ->select('pedidos.*', 'usuarios.nombre')
            ->orderBy('pedidos.total', 'asc')
            ->first();

        return response()->json($pedido);
    }

    /**
     * 10. Lista de pedidos agrupados por usuario (QUERY BUILDER)
     */
    public function pedidosAgrupadosPorUsuario()
    {
        $pedidos = DB::table('pedidos')
            ->join('usuarios', 'pedidos.id_usuario', '=', 'usuarios.id')
            ->select('usuarios.nombre', 'pedidos.producto', 'pedidos.cantidad', 'pedidos.total')
            ->orderBy('usuarios.nombre')
            ->get()
            ->groupBy('nombre');

        return response()->json($pedidos);
    }

    /**
     * Método para probar todas las consultas
     */
    public function probarTodasLasConsultas()
    {
        // Insertar datos limpios
        $this->insertarRegistros();

        $resultados = [
            'pedidos_usuario_2' => json_decode($this->pedidosUsuario2()->getContent(), true),
            'pedidos_con_usuarios' => json_decode($this->pedidosConUsuarios()->getContent(), true),
            'pedidos_rango_100_250' => json_decode($this->pedidosRango100a250()->getContent(), true),
            'usuarios_nombre_R' => json_decode($this->usuariosNombreR()->getContent(), true),
            'total_pedidos_usuario_5' => json_decode($this->totalPedidosUsuario5()->getContent(), true),
            'pedidos_con_usuarios_ordenados' => json_decode($this->pedidosConUsuariosOrdenados()->getContent(), true),
            'suma_total_pedidos' => json_decode($this->sumaTotalPedidos()->getContent(), true),
            'pedido_mas_economico' => json_decode($this->pedidoMasEconomico()->getContent(), true),
            'pedidos_agrupados_por_usuario' => json_decode($this->pedidosAgrupadosPorUsuario()->getContent(), true),
        ];

        return response()->json($resultados);
    }
}