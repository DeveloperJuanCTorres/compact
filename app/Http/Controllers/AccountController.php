<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\Taxonomy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AccountController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    private function common(Request $request, array $data = []): array
    {
        return array_merge([
            'business' => Company::findOrFail(1),
            'categories' => Taxonomy::whereHas('products', function ($query) {
                $query->where('stock', '>', 0);
            })->take(8)->get(),
            'accountUser' => $request->user(),
        ], $data);
    }

    private function page(Request $request, string $view, array $data = [])
    {
        return response()->view($view, $this->common($request, $data))
            ->header('Cache-Control', 'private, no-store');
    }

    // Todas las consultas de pedidos y direcciones se limitan al usuario
    // autenticado en el servidor. No se busca por email ni ID remitido del dueño.
    private function ownOrders(Request $request)
    {
        return Order::query()->where('user_id', $request->user()->id);
    }

    private function ownAddresses(Request $request)
    {
        return CustomerAddress::query()->where('user_id', $request->user()->id);
    }

    public function index(Request $request)
    {
        $orders = $this->ownOrders($request);
        $totalOrders = (clone $orders)->count();
        $inTransit = (clone $orders)->where('fulfillment_status', 'shipped')->count();
        $recentOrders = (clone $orders)->latest('id')->take(4)->get();
        $totalAddresses = $this->ownAddresses($request)->count();

        return $this->page($request, 'account.index', compact(
            'totalOrders', 'inTransit', 'recentOrders', 'totalAddresses'
        ));
    }

    public function profile(Request $request)
    {
        return $this->page($request, 'account.profile');
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:50'],
            'current_password' => ['nullable', 'string'],
        ], [
            'name.required' => 'Ingresa tu nombre completo.',
            'email.required' => 'Ingresa tu correo electrónico.',
            'email.email' => 'Ingresa un correo válido.',
            'email.unique' => 'El correo ya está registrado.',
            'phone.max' => 'El teléfono no puede tener más de 50 caracteres.',
        ]);

        $emailChanged = $data['email'] !== $user->email;
        if ($emailChanged && !Hash::check($data['current_password'] ?? '', $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Para cambiar el correo, confirma tu contraseña actual.',
            ]);
        }

        // Asignación explícita: no se acepta role_id, roles, avatar ni IDs de la solicitud.
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->phone = $data['phone'] ?? null;
        if ($emailChanged) {
            $user->email_verified_at = null;
            $user->setRememberToken(Str::random(60));
        }
        $user->save();

        if ($emailChanged) {
            $request->session()->regenerate();
        }

        return redirect()->route('account.profile.edit')->with('success', 'Tus datos se actualizaron correctamente.');
    }

    public function security(Request $request)
    {
        return $this->page($request, 'account.security');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Ingresa tu contraseña actual.',
            'password.required' => 'Ingresa una contraseña nueva.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $user = $request->user();
        if (!Hash::check($data['current_password'], $user->password)) {
            throw ValidationException::withMessages(['current_password' => 'La contraseña actual no es correcta.']);
        }

        $user->password = Hash::make($data['password']);
        $user->setRememberToken(Str::random(60));
        $user->save();
        $request->session()->regenerate();

        return redirect()->route('account.security')->with('success', 'Tu contraseña se actualizó correctamente.');
    }

    public function orders(Request $request)
    {
        $orders = $this->ownOrders($request)->latest('id')->paginate(10);

        return $this->page($request, 'account.orders', compact('orders'));
    }

    public function showOrder(Request $request, $order)
    {
        $order = $this->ownOrders($request)->with('items')->whereKey($order)->firstOrFail();

        return $this->page($request, 'account.order-detail', compact('order'));
    }

    public function addresses(Request $request)
    {
        $addresses = $this->ownAddresses($request)->latest('id')->get();

        return $this->page($request, 'account.addresses', [
            'addresses' => $addresses,
            'address' => new CustomerAddress(),
        ]);
    }

    private function addressData(Request $request): array
    {
        return $request->validate([
            'label' => ['required', 'string', 'max:60'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'reference' => ['nullable', 'string', 'max:255'],
        ], [
            'label.required' => 'Escribe una etiqueta, por ejemplo Casa u Oficina.',
            'recipient_name.required' => 'Ingresa el nombre de quien recibe.',
            'phone.required' => 'Ingresa un teléfono de contacto.',
            'address.required' => 'Ingresa la dirección.',
        ]);
    }

    public function storeAddress(Request $request)
    {
        $address = new CustomerAddress($this->addressData($request));
        $address->user_id = $request->user()->id;
        $address->save();

        return redirect()->route('account.addresses.index')->with('success', 'Dirección registrada.');
    }

    public function editAddress(Request $request, $address)
    {
        $address = $this->ownAddresses($request)->whereKey($address)->firstOrFail();

        return $this->page($request, 'account.address-edit', compact('address'));
    }

    public function updateAddress(Request $request, $address)
    {
        $address = $this->ownAddresses($request)->whereKey($address)->firstOrFail();
        $address->fill($this->addressData($request));
        $address->save();

        return redirect()->route('account.addresses.index')->with('success', 'Dirección actualizada.');
    }

    public function deleteAddress(Request $request, $address)
    {
        $address = $this->ownAddresses($request)->whereKey($address)->firstOrFail();
        $address->delete();

        return redirect()->route('account.addresses.index')->with('success', 'Dirección eliminada.');
    }
}
