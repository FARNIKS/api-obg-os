<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Http\Resources\UsuarioResource;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\CambiarContrasenaRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    private function encryptLegacyPassword(string $password): string
    {
        $ciphering = "AES-128-CTR";
        $options = 0;
        $encryption_iv = '1234567891011121';
        $encryption_key = "OBGOS";

        return openssl_encrypt($password, $ciphering, $encryption_key, $options, $encryption_iv);
    }

    public function login(LoginRequest $request)
    {
        try {
            // Los datos ya vienen 100% validados por LoginRequest
            $validated = $request->validated();

            $alias = str_replace("'", "", strtolower(trim($validated['alias'])));
            $password = $validated['password'];
            $domlogin = $validated['domlogin'];

            // 1. Buscar usuario en la base de datos por ALIAS
            $usuario = Usuario::where('ALIAS', $alias)->first();

            if (!$usuario) {
                throw new \Exception("El usuario no se encuentra registrado en el sistema.");
            }

            // Validar si la cuenta está activa (ESTATUS = 1 o ESTADO)
            if (isset($usuario->ESTATUS) && $usuario->ESTATUS != 1) {
                throw new \Exception("Tu cuenta está deshabilitada. Contacta al administrador.");
            }

            // 2. Autenticación según el tipo de acceso
            if ($domlogin == '1') {
                // --- LOGIN INTERNO (LDAP) ---
                $ldapHost = env('LDAP_HOST', 'ceo-ad-04.corp.obgroup.com');
                $LDAPCONN = @ldap_connect($ldapHost);

                if (!$LDAPCONN) {
                    throw new \Exception("No se pudo establecer conexión con el servidor LDAP.");
                }

                @ldap_set_option($LDAPCONN, LDAP_OPT_PROTOCOL_VERSION, 3);
                @ldap_set_option($LDAPCONN, LDAP_OPT_REFERRALS, 0);

                $LDAPRDN = str_replace('/', '\\', env('LDAP_USER', 'CORP\\adread'));
                $LDAPPASS = env('LDAP_PASSWORD', 'RdT22134%');

                if (!@ldap_bind($LDAPCONN, $LDAPRDN, $LDAPPASS)) {
                    Log::error("LDAP Service Bind Failed");
                    throw new \Exception("Error al conectar con el servicio corporativo LDAP.");
                }

                $filter = "(samaccountname=$alias)";
                $result = @ldap_search($LDAPCONN, "DC=corp,DC=obgroup,DC=com", $filter);

                if (!$result) {
                    throw new \Exception("Error al consultar el directorio activo.");
                }

                $entries = ldap_get_entries($LDAPCONN, $result);

                if (!isset($entries['count']) || $entries['count'] == 0) {
                    throw new \Exception("El usuario corporativo no existe en el directorio.");
                }

                $userDn = $entries[0]['dn'];

                if (!@ldap_bind($LDAPCONN, $userDn, $password)) {
                    throw new \Exception("Credenciales corporativas inválidas. Verifique su usuario y clave.");
                }

                @ldap_unbind($LDAPCONN);
            } else if ($domlogin == '2') {
                // --- LOGIN EXTERNO (LOCAL - BD) ---
                $encryptedInput = $this->encryptLegacyPassword($password);

                $passwordMatch = ($usuario->CONTRASENA === $encryptedInput) || Hash::check($password, $usuario->CONTRASENA);

                if (!$passwordMatch) {
                    throw new \Exception("Usuario o contraseña externa incorrectos.");
                }
            }

            // 3. Generación del Token Sanctum
            $token = $usuario->createToken('auth_token')->plainTextToken;
            $nombreCompleto = trim("{$usuario->NOMBRE} {$usuario->APELLIDO1} {$usuario->APELLIDO2}");

            return response()->json([
                "message"      => "Bienvenido " . ($nombreCompleto ?: $usuario->ALIAS),
                "access_token" => $token,
                "token_type"   => "Bearer",
                "domlogin"     => $domlogin,
                "usuario"      => new UsuarioResource($usuario)
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function cambiarContrasena(CambiarContrasenaRequest $request)
    {
        $validated = $request->validated();

        $alias = strtolower(trim($validated['alias']));
        $usuario = Usuario::where('ALIAS', $alias)->first();

        if (!$usuario) {
            return response()->json(['error' => 'Usuario no encontrado.'], 404);
        }

        // Verificar contraseña actual
        $encryptedCurrent = $this->encryptLegacyPassword($validated['current_password']);

        if ($usuario->CONTRASENA !== $encryptedCurrent && !Hash::check($validated['current_password'], $usuario->CONTRASENA)) {
            return response()->json(['error' => 'La contraseña actual no es correcta.'], 422);
        }

        // Cifrar la nueva contraseña con AES-128-CTR para mantener compatibilidad
        $newEncrypted = $this->encryptLegacyPassword($validated['new_password']);

        $usuario->update([
            'CONTRASENA' => $newEncrypted
        ]);

        return response()->json(['message' => 'Contraseña actualizada exitosamente.'], 200);
    }

    public function index()
    {
        return UsuarioResource::collection(Usuario::all());
    }
}
