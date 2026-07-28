<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Http\Resources\UsuarioResource;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\CambiarContrasenaRequest;
use App\Mail\ResetPasswordMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Exception;

class AuthController extends Controller
{
    /**
     * Cifra la contraseña utilizando la estrategia legacy (AES-128-CTR).
     */
    private function encryptLegacyPassword(string $password): string
    {
        $ciphering = "AES-128-CTR";
        $options = 0;
        $encryption_iv = '1234567891011121';
        $encryption_key = "OBGOS";

        return openssl_encrypt($password, $ciphering, $encryption_key, $options, $encryption_iv);
    }

    /**
     * Maneja el proceso de autenticación (LDAP o BD Local).
     */
    public function login(LoginRequest $request)
    {
        try {
            $validated = $request->validated();

            $alias = str_replace("'", "", strtolower(trim($validated['alias'])));
            $password = $validated['password'];
            $domlogin = $validated['domlogin'];

            // 1. Buscar usuario en la base de datos por ALIAS
            $usuario = Usuario::where('ALIAS', $alias)->first();

            if (!$usuario) {
                throw new Exception("El usuario no se encuentra registrado en el sistema.");
            }

            // Validar si la cuenta está activa
            if (isset($usuario->ESTATUS) && $usuario->ESTATUS != 1) {
                throw new Exception("Tu cuenta está deshabilitada. Contacta al administrador.");
            }

            // 2. Autenticación según el tipo de acceso
            if ($domlogin == '1') {
                // --- LOGIN INTERNO (LDAP) ---
                $ldapHost = env('LDAP_HOST', 'ceo-ad-04.corp.obgroup.com');
                $LDAPCONN = @ldap_connect($ldapHost);

                if (!$LDAPCONN) {
                    throw new Exception("No se pudo conectar con el servidor corporativo LDAP. Verifique que esté conectado a la VPN.");
                }

                @ldap_set_option($LDAPCONN, LDAP_OPT_PROTOCOL_VERSION, 3);
                @ldap_set_option($LDAPCONN, LDAP_OPT_REFERRALS, 0);
                @ldap_set_option($LDAPCONN, LDAP_OPT_NETWORK_TIMEOUT, 4);
                @ldap_set_option($LDAPCONN, LDAP_OPT_TIMELIMIT, 4);

                $LDAPRDN = str_replace('/', '\\', env('LDAP_USER', 'CORP\\adread'));
                $LDAPPASS = env('LDAP_PASSWORD', 'RdT22134%');

                if (!@ldap_bind($LDAPCONN, $LDAPRDN, $LDAPPASS)) {
                    $ldapError = ldap_error($LDAPCONN);
                    Log::error("LDAP Service Bind Failed: " . $ldapError);

                    throw new Exception("No fue posible comunicarse con el servidor LDAP. Asegúrese de estar conectado a la VPN de la empresa.");
                }

                $filter = "(samaccountname=$alias)";
                $result = @ldap_search($LDAPCONN, "DC=corp,DC=obgroup,DC=com", $filter);

                if (!$result) {
                    throw new Exception("Error al consultar el directorio activo LDAP.");
                }

                $entries = ldap_get_entries($LDAPCONN, $result);

                if (!isset($entries['count']) || $entries['count'] == 0) {
                    throw new Exception("El usuario corporativo '$alias' no existe en el Directorio Activo.");
                }

                $userDn = $entries[0]['dn'];

                if (!@ldap_bind($LDAPCONN, $userDn, $password)) {
                    throw new Exception("Credenciales corporativas inválidas. Verifique su usuario y contraseña.");
                }

                @ldap_unbind($LDAPCONN);
            } else if ($domlogin == '2') {
                // --- LOGIN EXTERNO (LOCAL - BD) ---
                $encryptedInput = $this->encryptLegacyPassword($password);

                $passwordMatch = ($usuario->CONTRASENA === $encryptedInput);

                if (!$passwordMatch && str_starts_with($usuario->CONTRASENA, '$2y$')) {
                    $passwordMatch = Hash::check($password, $usuario->CONTRASENA);
                }

                if (!$passwordMatch) {
                    throw new Exception("Usuario o contraseña externa incorrectos.");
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
        } catch (Exception $e) {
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

        $encryptedCurrent = $this->encryptLegacyPassword($validated['current_password']);
        $passwordMatch = ($usuario->CONTRASENA === $encryptedCurrent);

        if (!$passwordMatch && str_starts_with($usuario->CONTRASENA, '$2y$')) {
            $passwordMatch = Hash::check($validated['current_password'], $usuario->CONTRASENA);
        }

        if (!$passwordMatch) {
            return response()->json(['error' => 'La contraseña actual no es correcta.'], 422);
        }

        $newEncrypted = $this->encryptLegacyPassword($validated['new_password']);

        $usuario->update([
            'CONTRASENA' => $newEncrypted
        ]);

        return response()->json(['message' => 'Contraseña actualizada exitosamente.'], 200);
    }

    /**
     * Solicita el envío de enlace para restablecer la contraseña.
     */
    public function solicitarResetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ], [
            'email.required' => 'El correo electrónico es requerido.',
            'email.email'    => 'Ingrese un correo electrónico válido.'
        ]);

        $email = strtolower(trim($request->email));

        // Buscar usuario en BD por CORREO
        $usuario = Usuario::where('CORREO', $email)->first();

        if (!$usuario) {
            return response()->json([
                'error' => 'El correo no se encuentra registrado en el sistema.'
            ], 404);
        }

        if (isset($usuario->ESTATUS) && $usuario->ESTATUS != 1) {
            return response()->json([
                'error' => 'La cuenta asociada a este correo se encuentra inactiva.'
            ], 403);
        }

        try {
            // Generar Token
            $plainToken = Str::random(64);

            // Guardar en la tabla password_reset_tokens
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $email],
                [
                    'token'      => Hash::make($plainToken),
                    'created_at' => Carbon::now()
                ]
            );

            // URL para React
            $frontendUrl = config('app.frontend_url', env('FRONTEND_URL', 'http://localhost:5173'));
            $resetUrl = "{$frontendUrl}/reset-password?token={$plainToken}&email=" . urlencode($email);

            // Enviar Correo
            $nombreUsuario = trim("{$usuario->NOMBRE} {$usuario->APELLIDO1}") ?: $usuario->ALIAS;
            Mail::to($email)->send(new ResetPasswordMail($resetUrl, $nombreUsuario));

            return response()->json([
                'message' => 'Se ha enviado un enlace de recuperación a su correo electrónico.'
            ], 200);
        } catch (Exception $e) {
            Log::error("Error enviando correo de recuperación: " . $e->getMessage());
            return response()->json([
                'error' => 'No se pudo enviar el correo de recuperación. Intente más tarde.'
            ], 500);
        }
    }

    /**
     * Valida el token y actualiza la contraseña del usuario.
     */
    public function resetearContrasena(Request $request)
    {
        $request->validate([
            'token'                 => 'required|string',
            'email'                 => 'required|email',
            'password'              => 'required|string|min:6|confirmed',
        ], [
            'password.confirmed'    => 'Las contraseñas no coinciden.',
            'password.min'          => 'La contraseña debe tener al menos 6 caracteres.'
        ]);

        $email = strtolower(trim($request->email));

        // Obtener registro de token
        $resetData = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (!$resetData) {
            return response()->json(['error' => 'Solicitud de restablecimiento inválida o inexistente.'], 400);
        }

        // Expiración a los 30 minutos
        if (Carbon::parse($resetData->created_at)->addMinutes(30)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            return response()->json(['error' => 'El enlace ha expirado. Solicite uno nuevo.'], 400);
        }

        // Comparar token ingresado con la versión hasheada en la BD
        if (!Hash::check($request->token, $resetData->token)) {
            return response()->json(['error' => 'El enlace de restablecimiento es inválido.'], 400);
        }

        $usuario = Usuario::where('CORREO', $email)->first();

        if (!$usuario) {
            return response()->json(['error' => 'Usuario no encontrado.'], 404);
        }

        // Cifrado Legacy AES-128-CTR para guardar en la BD
        $newEncryptedPassword = $this->encryptLegacyPassword($request->password);

        $usuario->update([
            'CONTRASENA' => $newEncryptedPassword
        ]);

        // Eliminar token ya consumido
        DB::table('password_reset_tokens')->where('email', $email)->delete();

        return response()->json([
            'message' => 'Contraseña actualizada exitosamente. Ya puede iniciar sesión.'
        ], 200);
    }

    public function logout(Request $request)
    {
        try {
            if ($request->user() && $request->user()->currentAccessToken()) {
                $request->user()->currentAccessToken()->delete();
            }

            return response()->json(['message' => 'Sesión cerrada correctamente.'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Sesión cerrada localmente.'], 200);
        }
    }

    public function index()
    {
        return UsuarioResource::collection(Usuario::all());
    }
}
