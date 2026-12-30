<?php

namespace App\Http\Controllers;

use App\Mail\NewOrder;
use App\Mail\OrderConfirmed;
use App\Models\Order;
use Illuminate\Http\Request;
use Culqi\Culqi;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class CulqiController extends Controller
{
    public function pagar(Request $request)
    {
        DB::beginTransaction();

        try {

            // $order = Order::create([
            //     'status' => 'PENDING',
            //     'total' => floatval(str_replace(',', '', Cart::subtotal())),
            //     'customer_name' => $request->nombre,
            //     'customer_lastname' => $request->apellidos,
            //     'customer_email' => $request->email,
            //     'customer_phone' => $request->telefono,
            //     'customer_address' => $request->direccion,
            // ]);

            $order = new Order([
                'status' => 'PENDING',
                'total' => floatval(
                    str_replace(',', '', Cart::subtotal())
                ),
                'customer_name' => $request->nombre,
                'customer_lastname' => $request->apellidos,
                'customer_email' => $request->email,
                'customer_phone' => $request->telefono,
                'customer_address' => $request->direccion,
            ]);

            // Vincular el pedido con el cliente autenticado
            $order->user_id = $request->user()
                ? $request->user()->id
                : null;

            $order->save();

            foreach (Cart::content() as $item) {

                $fullName = $item->name;

                if ($item->options->color_name) {
                    $fullName .= ' - Color: '.$item->options->color_name;
                }

                if ($item->options->size_name) {
                    $fullName .= ' - Talla: '.$item->options->size_name;
                }

                $order->items()->create([
                    'product_name' => $fullName,
                    'product_price' => $item->price,
                    'quantity' => $item->qty,
                    'subtotal' => $item->price * $item->qty
                ]);
            }

            $culqi = new Culqi([
                'api_key' => env('CULQI_SECRET_KEY')
            ]);

            $charge = $culqi->Charges->create([
                "amount" => (int)(floatval(str_replace(',', '', Cart::subtotal())) * 100),
                "capture" => true,
                "currency_code" => "PEN",
                "description" => "Pedido #".$order->id,
                "email" => $request->email,
                "source_id" => $request->token,

                "antifraud_details" => [
                    "address" => $request->direccion,
                    "address_city" => "LIMA",
                    "country_code" => "PE",
                    "first_name" => $request->nombre,
                    "last_name" => $request->apellidos,
                    "phone_number" => $request->telefono
                ],

                "metadata" => [
                    "order_id" => $order->id
                ]
            ]);

            $order->update([
                'status' => 'PAID'
            ]);

            Mail::to($order->customer_email)
                ->send(new OrderConfirmed($order));

            Mail::to('pedidos@compactseguridad.com')
                ->send(new NewOrder($order));

            Cart::destroy();

            DB::commit();

            return response()->json([
                'status' => true,
                'msg' => 'Pago realizado correctamente.'
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'msg' => $e->getMessage()
            ],500);
        }
    }
}
