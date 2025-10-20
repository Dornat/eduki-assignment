<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function generate(Request $request): JsonResponse
    {
        $code = $this->generateCode();

        $voucher = new Voucher();
        $voucher->discount = $request->json()->get('discount');
        $voucher->code = $code;
        $voucher->save();

        return response()->json(['code' => $code]);
    }

    protected function generateCode(): string
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $length = 7;
        $code = '';
        for ($i = 0; $i < $length; $i++) {
            $code .= $characters[random_int(0, strlen($characters) - 1)];
        }
        return $code;
    }

    public function apply(Request $request): JsonResponse
    {
        $requestArr = $request->json()->all();

        $items = $requestArr['items'];
        $code = $requestArr['code'];
        $voucher = Voucher::where('code', $code)->first();
        $totalPrice = array_sum(array_column($items, 'price'));
        $discount = min($voucher->discount, $totalPrice);

        $shares = [];
        $sumFloor = 0;

        foreach ($items as $i => $item) {
            $exact = $item['price'] / $totalPrice * $discount;
            $floor = (int)floor($exact);
            $fraction = $exact - $floor;
            $shares[$i] = [
                'id' => $item['id'],
                'price' => $item['price'],
                'discount' => $floor,
                'fraction' => $fraction,
            ];
            $sumFloor += $floor;
        }

        $remaining = $discount - $sumFloor;

        usort($shares, function ($a, $b) {
            return $b['fraction'] <=> $a['fraction'];
        });

        for ($i = 0; $i < count($shares) && $remaining > 0; $i++) {
            if ($shares[$i]['discount'] < $shares[$i]['price']) {
                $shares[$i]['discount'] += 1;
                $remaining -= 1;
            }
        }

        usort($shares, function ($a, $b) {
            return $a['id'] <=> $b['id'];
        });

        $result = [];
        foreach ($shares as $share) {
            $result[] = [
                'id' => $share['id'],
                'price' => $share['price'],
                'price_with_discount' => $share['price'] - $share['discount'],
            ];
        }

        return response()->json(['items' => $result, 'code' => $code]);
    }
}
