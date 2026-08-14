<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use App\Http\Requests\StoreUsuarioRequest;
use App\Http\Requests\UpdateUsuarioRequest;
use App\Http\Resources\UsuarioResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UsuarioController extends Controller

{
    public function getUsuariosActivos(): JsonResponse
    {
        // Usamos whereNested o agrupamos para soportar minúscula/mayúscula y asegurar ID > 0
        $usuarios = Usuario::where('ESTADO', 1)
            ->where(function ($query) {
                $query->where('ID', '>', 0)
                    ->orWhere('id', '>', 0);
            })
            ->get()
            ->map(function ($usuario) {
                return [
                    'id' => $usuario->ID ?? $usuario->id,
                    'nombreCompleto' => trim(
                        ($usuario->NOMBRE ?? $usuario->nombre ?? '') . ' ' .
                            ($usuario->APELLIDO1 ?? $usuario->apellido1 ?? '') . ' ' .
                            ($usuario->APELLIDO2 ?? $usuario->apellido2 ?? '')
                    ),
                ];
            });

        return response()->json([
            'data' => $usuarios
        ], 200);
    }

    public function getLideresYAdmins(): JsonResponse
    {
        try {
            // Agregamos la condición de que el ID sea mayor a 0
            $lideresYAdmins = Usuario::where('ESTADO', 1)
                ->where(function ($query) {
                    $query->where('ID', '>', 0)
                        ->orWhere('id', '>', 0);
                })
                ->whereIn('ROL', ['lider', 'administrador', 'admin']) // Roles permitidos
                ->with(['puesto', 'pais', 'cliente', 'grupo', 'lider'])
                ->get();

            return response()->json([
                'status'  => true,
                'message' => 'Líderes y administradores obtenidos correctamente',
                'data'    => UsuarioResource::collection($lideresYAdmins)
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Error al obtener la lista de líderes y administradores',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
    /**
     * Listar todos los usuarios con opción de incluir relaciones.
     */
    public function index(): AnonymousResourceCollection
    {
        $usuarios = Usuario::with(['puesto', 'pais', 'grupo', 'cliente', 'lider'])->get();
        return UsuarioResource::collection($usuarios);
    }

    /**
     * Crear un nuevo usuario.
     */
    public function store(StoreUsuarioRequest $request): JsonResponse
    {
        $data = $request->validated();

        if (isset($data['CONTRASENA'])) {
            $data['CONTRASENA'] = bcrypt($data['CONTRASENA']);
        }

        $usuario = Usuario::create($data);

        return response()->json([
            'message' => 'Usuario creado exitosamente',
            'data'    => new UsuarioResource($usuario->load(['puesto', 'pais', 'grupo', 'cliente']))
        ], 201);
    }

    /**
     * Mostrar un usuario en específico por su ID.
     */
    public function show($id): JsonResponse
    {
        $usuario = Usuario::with(['puesto', 'pais', 'grupo', 'cliente', 'lider'])->find($id);

        if (!$usuario) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        return response()->json([
            'data' => new UsuarioResource($usuario)
        ], 200);
    }

    /**
     * Actualizar datos de un usuario.
     */
    public function update(UpdateUsuarioRequest $request, $id): JsonResponse
    {
        $usuario = Usuario::find($id);

        if (!$usuario) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        $data = $request->validated();

        if (isset($data['CONTRASENA']) && !empty($data['CONTRASENA'])) {
            $data['CONTRASENA'] = bcrypt($data['CONTRASENA']);
        } else {
            unset($data['CONTRASENA']);
        }

        $usuario->update($data);

        return response()->json([
            'message' => 'Usuario actualizado exitosamente',
            'data'    => new UsuarioResource($usuario->fresh(['puesto', 'pais', 'grupo', 'cliente']))
        ], 200);
    }

    /**
     * Eliminar usuario por ID.
     */
    public function destroy($id)
    {
        $usuario = Usuario::findOrFail($id);

        // Borrado lógico: Desactivar en lugar de eliminar físicamente
        $usuario->update(['ESTADO' => 0]);

        return response()->json([
            'message' => 'Usuario desactivado correctamente.'
        ], 200);
    }

    public function buscarLdap(Request $request): JsonResponse
    {
        $alias = trim($request->input('Alias', ''));

        if (empty($alias) || strlen($alias) < 2) {
            return response()->json([], 200);
        }

        if (!extension_loaded('ldap')) {
            return response()->json(['error' => 'La extensión LDAP de PHP no está habilitada.'], 500);
        }

        try {
            $ldapHost = env('LDAP_HOST', '10.0.7.92');
            $LDAPCONN = @ldap_connect($ldapHost);

            if (!$LDAPCONN) {
                return response()->json(['error' => 'No se pudo conectar al servidor LDAP'], 500);
            }

            @ldap_set_option($LDAPCONN, LDAP_OPT_PROTOCOL_VERSION, 3);
            @ldap_set_option($LDAPCONN, LDAP_OPT_REFERRALS, 0);
            @ldap_set_option($LDAPCONN, LDAP_OPT_NETWORK_TIMEOUT, 4);
            @ldap_set_option($LDAPCONN, LDAP_OPT_TIMELIMIT, 4);

            $LDAPRDN = str_replace('/', '\\', env('LDAP_USER', 'CORP\adread'));
            $LDAPPASS = env('LDAP_PASSWORD', 'RdT22134%');

            $ldapBind = @ldap_bind($LDAPCONN, $LDAPRDN, $LDAPPASS);

            if (!$ldapBind) {
                $ldapError = ldap_error($LDAPCONN);
                Log::error("LDAP Service Bind Failed in buscarLdap: " . $ldapError);
                return response()->json(['error' => 'Falló la autenticación con el Active Directory'], 500);
            }

            $ldapBaseDn = env('LDAP_DN', 'DC=corp,DC=obgroup,DC=com');
            $filter = "(&(objectCategory=person)(objectClass=user)(samaccountname=*$alias*))";

            $result = @ldap_search($LDAPCONN, $ldapBaseDn, $filter);

            if (!$result) {
                @ldap_unbind($LDAPCONN);
                return response()->json([], 200);
            }

            $entries = ldap_get_entries($LDAPCONN, $result);
            $usuariosLdap = [];

            for ($i = 0; $i < ($entries['count'] ?? 0); $i++) {
                $usuariosLdap[] = [
                    'alias'    => $entries[$i]['samaccountname'][0] ?? ($entries[$i]['sAMAccountName'][0] ?? ''),
                    'nombre'   => $entries[$i]['givenname'][0] ?? ($entries[$i]['givenName'][0] ?? ''),
                    'apellido' => $entries[$i]['sn'][0] ?? ($entries[$i]['sn'][0] ?? ''),
                    'correo'   => $entries[$i]['mail'][0] ?? ($entries[$i]['mail'][0] ?? ''),
                ];
            }

            @ldap_unbind($LDAPCONN);

            return response()->json($usuariosLdap, 200);
        } catch (\Exception $e) {
            Log::error("Excepción en buscarLdap: " . $e->getMessage() . " en la línea " . $e->getLine());
            return response()->json([
                'error' => 'Error interno en la búsqueda LDAP',
                'detalle' => $e->getMessage()
            ], 500);
        }
    }
}
