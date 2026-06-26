<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\CustomerLoyaltyAccount;
use App\Models\CustomerRegistrationFlow;
use App\Services\OtpChannelService;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class CustomerAuthController extends Controller
{
    public function showLogin(): Response
    {
        return Inertia::render('Auth/LoginStep');
    }

    public function showRegisterEmail(): Response
    {
        return Inertia::render('Auth/RegisterEmailStep');
    }

    public function showVerifyEmail(Request $request): Response
    {
        return Inertia::render('Auth/VerifyEmailStep', [
            'initialEmail' => $request->query('email', ''),
        ]);
    }

    public function showIdentity(Request $request): Response
    {
        return Inertia::render('Auth/IdentityStep', [
            'initialEmail' => $request->query('email', ''),
        ]);
    }

    public function showAddress(Request $request): Response
    {
        return Inertia::render('Auth/AddressStep', [
            'initialEmail' => $request->query('email', ''),
        ]);
    }

    public function showPhone(Request $request): Response
    {
        return Inertia::render('Auth/PhoneStep', [
            'initialEmail' => $request->query('email', ''),
        ]);
    }

    public function showPhoneVerify(Request $request): Response
    {
        return Inertia::render('Auth/PhoneVerifyStep', [
            'initialEmail' => $request->query('email', ''),
            'initialPhone' => $request->query('phone', ''),
        ]);
    }

    public function showPassword(Request $request): Response
    {
        return Inertia::render('Auth/PasswordStep', [
            'initialEmail' => $request->query('email', ''),
        ]);
    }

    public function sendRegisterEmailOtp(
        Request $request,
        OtpService $otpService,
        OtpChannelService $otpChannelService
    ) {
        $request->validate([
            'email' => ['required', 'email', 'max:160'],
        ]);

        $email = strtolower(trim($request->email));

        if (Customer::where('email', $email)->exists()) {
            return response()->json([
                'message' => 'Ese correo ya está registrado. Inicia sesión.',
            ], 422);
        }

        $rateKey = 'register-email-otp:' . $request->ip() . ':' . $email;

        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            return response()->json([
                'message' => 'Has pedido demasiados códigos. Espera un momento.',
            ], 429);
        }

        if ($otpService->hasRecentSend($email, 'register_email', 'email', 60)) {
            return response()->json([
                'message' => 'Ya te enviamos un código hace poco. Espera un minuto.',
            ], 429);
        }

        RateLimiter::hit($rateKey, 3600);

        CustomerRegistrationFlow::updateOrCreate(
            ['email' => $email],
            [
                'status' => 'pending_email_verification',
                'expires_at' => now()->addHours(12),
            ]
        );

        $code = $otpService->generate($email, 'register_email', 'email');

        if ($code === '__ACTIVE_OTP_EXISTS__') {
            return response()->json([
                'message' => 'Ya tienes un código activo. Revisa tu correo.',
            ]);
        }

        $otpChannelService->send('email', $email, $code);

        return response()->json([
            'message' => 'Te enviamos un código de verificación a tu correo.',
        ]);
    }

    public function verifyRegisterEmailOtp(Request $request, OtpService $otpService)
    {
        $request->validate([
            'email' => ['required', 'email', 'max:160'],
            'code' => ['required', 'string', 'size:6'],
        ]);

        $email = strtolower(trim($request->email));

        $valid = $otpService->verify($email, $request->code, 'register_email', 'email');

        if (! $valid) {
            return response()->json([
                'message' => 'El código no es válido o ya expiró.',
            ], 422);
        }

        $flow = CustomerRegistrationFlow::where('email', $email)->firstOrFail();

        $flow->update([
            'email_verified_at' => now(),
            'status' => 'pending_identity',
        ]);

        return response()->json([
            'message' => 'Correo validado correctamente.',
            'redirect' => '/register/identity?email=' . urlencode($email),
        ]);
    }

    public function saveIdentity(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'max:160'],
            'name' => ['required', 'string', 'max:140'],
            'document_type' => ['required', 'in:CC,CE,PP'],
            'document_number' => ['required', 'string', 'max:50'],
        ]);

        $flow = CustomerRegistrationFlow::where('email', strtolower(trim($request->email)))->firstOrFail();

        if (! $flow->email_verified_at) {
            return response()->json([
                'message' => 'Debes validar el correo antes de continuar.',
            ], 422);
        }

        $flow->update([
            'name' => $request->name,
            'document_type' => $request->document_type,
            'document_number' => $request->document_number,
            'status' => 'pending_address',
        ]);

        return response()->json([
            'message' => 'Datos guardados correctamente.',
            'redirect' => '/register/address?email=' . urlencode($flow->email),
        ]);
    }

    public function saveAddress(
        Request $request,
        \App\Services\AddressCoverageService $coverageService
    ) {
        $request->validate([
            'email' => ['required', 'email', 'max:160'],
            'label' => ['nullable', 'string', 'max:60'],
            'recipient_name' => ['nullable', 'string', 'max:140'],
            'phone' => ['nullable', 'string', 'max:30'],
            'city' => ['required', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'max:120'],
            'zone_type' => ['nullable', 'string', 'max:30'],
            'zone_name' => ['nullable', 'string', 'max:140'],
            'address_line' => ['required', 'string', 'max:255'],
            'formatted_address' => ['nullable', 'string', 'max:255'],
            'mapbox_place_id' => ['nullable', 'string', 'max:191'],
            'property_type' => ['nullable', 'string', 'max:30'],
            'block' => ['nullable', 'string', 'max:60'],
            'tower' => ['nullable', 'string', 'max:60'],
            'floor' => ['nullable', 'string', 'max:30'],
            'apartment' => ['nullable', 'string', 'max:30'],
            'reference' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'source' => ['nullable', 'string', 'max:20'],
        ]);

        $flow = CustomerRegistrationFlow::where('email', strtolower(trim($request->email)))->firstOrFail();

        $coverage = $coverageService->validate([
            'city' => $request->city,
            'state' => $request->state,
            'zone_name' => $request->zone_name,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        if (! $coverage['covered']) {
            return response()->json([
                'message' => $coverage['message'],
                'coverage' => $coverage,
            ], 422);
        }

        $flow->update([
            'address_data' => [
                'label' => $request->label ?: 'Principal',
                'recipient_name' => $request->recipient_name,
                'phone' => $request->phone,
                'city' => $request->city,
                'state' => $request->state,
                'country_code' => 'CO',
                'zone_type' => $request->zone_type,
                'zone_name' => $request->zone_name,
                'zone_slug' => app(\App\Services\AddressCoverageService::class)->slugify($request->zone_name),
                'address_line' => $request->address_line,
                'formatted_address' => $request->formatted_address,
                'mapbox_place_id' => $request->mapbox_place_id,
                'property_type' => $request->property_type,
                'block' => $request->block,
                'tower' => $request->tower,
                'floor' => $request->floor,
                'apartment' => $request->apartment,
                'reference' => $request->reference,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'source' => $request->source ?: 'manual',
                'coverage_status' => $coverage['coverage_status'],
                'delivery_zone_id' => $coverage['delivery_zone_id'],
                'delivery_fee' => $coverage['delivery_fee'],
                'estimated_time_min' => $coverage['estimated_time_min'],
                'estimated_time_max' => $coverage['estimated_time_max'],
                'distance_km' => $coverage['distance_km'],
                'validated_at' => now()->toDateTimeString(),
            ],
            'status' => 'pending_phone',
        ]);

        return response()->json([
            'message' => 'Dirección guardada correctamente.',
            'redirect' => '/register/phone?email=' . urlencode($flow->email),
            'coverage' => $coverage,
        ]);
    }

    public function savePhone(
        Request $request,
        OtpService $otpService,
        OtpChannelService $otpChannelService
    ) {
        $request->validate([
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'string', 'max:30'],
        ]);

        $flow = CustomerRegistrationFlow::where('email', strtolower(trim($request->email)))->firstOrFail();

        $phone = trim($request->phone);
        $rateKey = 'register-phone-otp:' . $request->ip() . ':' . $phone;

        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            return response()->json([
                'message' => 'Has pedido demasiados códigos al teléfono. Espera un momento.',
            ], 429);
        }

        if ($otpService->hasRecentSend($phone, 'verify_phone', 'sms', 60)) {
            return response()->json([
                'message' => 'Ya te enviamos un código hace poco. Espera un minuto.',
            ], 429);
        }

        RateLimiter::hit($rateKey, 3600);

        $flow->update([
            'phone' => $phone,
            'status' => 'pending_phone_verification',
        ]);

        $code = $otpService->generate($phone, 'verify_phone', 'sms');

        if ($code === '__ACTIVE_OTP_EXISTS__') {
            return response()->json([
                'message' => 'Ya tienes un código activo enviado al teléfono.',
                'redirect' => '/register/phone-verify?email=' . urlencode($flow->email) . '&phone=' . urlencode($phone),
            ]);
        }

        $otpChannelService->send('sms', $phone, $code);

        return response()->json([
            'message' => 'Te enviamos un código al teléfono.',
            'redirect' => '/register/phone-verify?email=' . urlencode($flow->email) . '&phone=' . urlencode($phone),
        ]);
    }

    public function verifyPhoneOtp(Request $request, OtpService $otpService)
    {
        $request->validate([
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'string', 'max:30'],
            'code' => ['required', 'string', 'size:6'],
        ]);

        $valid = $otpService->verify($request->phone, $request->code, 'verify_phone', 'sms');

        if (! $valid) {
            return response()->json([
                'message' => 'El código del teléfono no es válido o expiró.',
            ], 422);
        }

        $flow = CustomerRegistrationFlow::where('email', strtolower(trim($request->email)))->firstOrFail();

        $flow->update([
            'phone_verified_at' => now(),
            'phone_verification_channel' => 'sms',
            'status' => 'pending_password',
        ]);

        return response()->json([
            'message' => 'Teléfono validado correctamente.',
            'redirect' => '/register/password?email=' . urlencode($flow->email),
        ]);
    }

    public function savePassword(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'max:160'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $flow = CustomerRegistrationFlow::where('email', strtolower(trim($request->email)))->firstOrFail();

        $flow->update([
            'password' => Hash::make($request->password),
            'status' => 'completed',
        ]);

        return response()->json([
            'message' => 'Contraseña guardada correctamente.',
        ]);
    }

    public function finalizeRegistration(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'max:160'],
        ]);

        $flow = CustomerRegistrationFlow::where('email', strtolower(trim($request->email)))->firstOrFail();

        if (
            ! $flow->email_verified_at ||
            ! $flow->name ||
            ! $flow->document_type ||
            ! $flow->document_number ||
            ! $flow->address_data ||
            ! $flow->phone ||
            ! $flow->phone_verified_at ||
            ! $flow->password
        ) {
            return response()->json([
                'message' => 'El registro aún no está completo.',
            ], 422);
        }

        if (Customer::where('email', $flow->email)->exists()) {
            return response()->json([
                'message' => 'Ya existe una cuenta con ese correo.',
            ], 422);
        }

        $customer = null;

        DB::transaction(function () use ($flow, &$customer) {
            $customer = Customer::create([
                'name' => $flow->name,
                'phone' => $flow->phone,
                'email' => $flow->email,
                'document_type' => $flow->document_type,
                'document_number' => $flow->document_number,
                'status' => 'active',
                'email_verified_at' => $flow->email_verified_at,
                'phone_verified_at' => $flow->phone_verified_at,
                'registered_at' => now(),
                'last_login_at' => now(),
                'customer_code' => 'SHI-' . strtoupper(Str::random(8)),
                'password' => $flow->password,
            ]);

            CustomerAddress::create([
                'customer_id' => $customer->id,
                'delivery_zone_id' => $flow->address_data['delivery_zone_id'] ?? null,
                'label' => $flow->address_data['label'] ?? 'Principal',
                'recipient_name' => $flow->address_data['recipient_name'] ?? null,
                'phone' => $flow->address_data['phone'] ?? $customer->phone,
                'city' => $flow->address_data['city'] ?? null,
                'state' => $flow->address_data['state'] ?? null,
                'country_code' => $flow->address_data['country_code'] ?? 'CO',
                'zone_type' => $flow->address_data['zone_type'] ?? null,
                'zone_name' => $flow->address_data['zone_name'] ?? null,
                'zone_slug' => $flow->address_data['zone_slug'] ?? null,
                'address_line' => $flow->address_data['address_line'] ?? null,
                'formatted_address' => $flow->address_data['formatted_address'] ?? null,
                'mapbox_place_id' => $flow->address_data['mapbox_place_id'] ?? null,
                'property_type' => $flow->address_data['property_type'] ?? null,
                'block' => $flow->address_data['block'] ?? null,
                'tower' => $flow->address_data['tower'] ?? null,
                'floor' => $flow->address_data['floor'] ?? null,
                'apartment' => $flow->address_data['apartment'] ?? null,
                'reference' => $flow->address_data['reference'] ?? null,
                'latitude' => $flow->address_data['latitude'] ?? null,
                'longitude' => $flow->address_data['longitude'] ?? null,
                'source' => $flow->address_data['source'] ?? 'manual',
                'coverage_status' => $flow->address_data['coverage_status'] ?? 'pending',
                'delivery_fee' => $flow->address_data['delivery_fee'] ?? null,
                'estimated_time_min' => $flow->address_data['estimated_time_min'] ?? null,
                'estimated_time_max' => $flow->address_data['estimated_time_max'] ?? null,
                'distance_km' => $flow->address_data['distance_km'] ?? null,
                'validated_at' => $flow->address_data['validated_at'] ?? now(),
                'is_default' => true,
                'is_active' => true,
            ]);

            CustomerLoyaltyAccount::create([
                'customer_id' => $customer->id,
                'loyalty_code' => 'LOY-' . strtoupper(Str::random(8)),
                'points_balance' => 0,
                'completed_orders_count' => 0,
                'completed_orders_amount' => 0,
                'tier' => 'base',
            ]);

            $flow->delete();
        });

        auth('customer')->login($customer);

        return response()->json([
            'message' => 'Registro completado correctamente.',
            'redirect' => '/account',
            'customer' => $customer,
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'max:160'],
            'password' => ['required', 'string'],
        ]);

        $customer = Customer::where('email', strtolower(trim($request->email)))->first();

        if (! $customer || ! Hash::check($request->password, $customer->password)) {
            return response()->json([
                'message' => 'Credenciales inválidas.',
            ], 422);
        }

        if ($customer->status !== 'active') {
            return response()->json([
                'message' => 'Tu cuenta no está activa.',
            ], 422);
        }

        $customer->update([
            'last_login_at' => now(),
        ]);

        auth('customer')->login($customer);

        return response()->json([
            'message' => 'Inicio de sesión exitoso.',
            'redirect' => '/account',
            'customer' => $customer,
        ]);
    }

    public function logout(Request $request)
    {
        auth('customer')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'message' => 'Sesión cerrada correctamente.',
        ]);
    }
}
