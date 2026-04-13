<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\DetailPembelian;
use App\Models\Product;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembelianController extends Controller
{
    public function index()
    {
        $pembelians = Pembelian::with(['user', 'member', 'detailPembelians.product'])->latest()->get();
        $view = auth()->user()->role === 'admin' ? 'admin.pembelian.index' : 'petugas.pembelian.index';
        return view($view, compact('pembelians'));
    }

    public function create()
    {
        if (request('step') === 'pembeli') {
            $cart = session('cart', []);
            if (empty($cart)) return redirect()->route('petugas.pembelian.create');
            return view('petugas.pembelian.pembeli', [
                'cart'  => $cart,
                'total' => array_sum(array_column($cart, 'subtotal'))
            ]);
        }

        return view('petugas.pembelian.create', [
            'products' => Product::where('stok', '>', 0)->get()
        ]);
    }

    public function storePembeli(Request $request)
    {
        $request->validate([
            'status_member' => 'required|in:member,bukan_member',
            'no_telepon'    => 'required_if:status_member,member|nullable|string|regex:/^08[0-9]{8,11}$/',
            'bayar'         => 'required|numeric|min:0'
        ]);

        $cart  = session('cart', []);
        $total = array_sum(array_column($cart, 'subtotal'));
        $bayar = str_replace('.', '', $request->bayar);

        if ($bayar < $total) {
            return back()->withErrors(['bayar' => 'Uang yang dibayarkan kurang'])->withInput();
        }

        $nama = 'Bukan Member';
        if ($request->status_member === 'member' && $request->no_telepon) {
            $member = Member::where('no_telepon', $request->no_telepon)->first();
            $nama   = $member ? $member->nama : 'Member Baru';
      }

        session(['pembeli' => [
            'nama'          => $nama,
            'status_member' => $request->status_member,
            'no_telepon'    => $request->no_telepon,
            'bayar'         => $bayar,
            'total'         => $total
        ]]);

        return redirect()->route('petugas.pembelian.poin');
    }

    public function checkMember(Request $request)
    {
        $member = Member::where('no_telepon', $request->no_telepon)->first();

        return $member
            ? response()->json(['exists' => true, 'nama' => $member->nama, 'poin' => $member->poin])
            : response()->json(['exists' => false]);
    }

    public function showPoin()
    {
        $pembeli = session('pembeli');
        if (!$pembeli) return redirect()->route('petugas.pembelian.create');

        $member      = null;
        $isNewMember = false;
        $poinDidapat = $pembeli['status_member'] === 'member' ? floor($pembeli['total'] * 0.01) : 0;

        if ($pembeli['status_member'] === 'member') {
            $member      = Member::where('no_telepon', $pembeli['no_telepon'])->first();
            $isNewMember = !$member;
        }

        return view('petugas.pembelian.poin', compact('pembeli', 'member', 'poinDidapat', 'isNewMember') + [
            'cart' => session('cart', [])
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'poin_digunakan'  => 'nullable|integer|min:0',
            'nama_member_baru' => 'nullable|string|max:255'
        ]);

        $pembeli = session('pembeli');
        $cart    = session('cart', []);

        if (!$pembeli || empty($cart)) return redirect()->route('petugas.pembelian.create');

        DB::beginTransaction();
        try {
            $poinDigunakan = $request->poin_digunakan ?? 0;
            $poinDidapat   = $pembeli['status_member'] === 'member' ? floor($pembeli['total'] * 0.01) : 0;
            $totalHarga    = $pembeli['total'] - $poinDigunakan;
            $member        = null;

            if ($pembeli['status_member'] === 'member') {
                $member = Member::firstOrCreate(
                    ['no_telepon' => $pembeli['no_telepon']],
                    ['nama' => $request->nama_member_baru ?? 'Member Baru', 'poin' => 0]
                );
                if ($poinDigunakan > $member->poin) {
                    return back()->withErrors(['poin_digunakan' => 'Poin yang digunakan melebihi poin yang dimiliki'])->withInput();
                }
                if ($poinDigunakan > 0) $member->decrement('poin', $poinDigunakan);
                $member->increment('poin', $poinDidapat);
            }

            $pembelian = Pembelian::create([
                'user_id'        => auth()->id(),
                'member_id'      => $member?->id,
                'nama_pembeli'   => $member ? $member->nama : $pembeli['nama'],
                'total_harga'    => $totalHarga,
                'bayar'          => $pembeli['bayar'],
                'kembalian'      => $pembeli['bayar'] - $totalHarga,
                'poin_digunakan' => $poinDigunakan,
                'poin_didapat'   => $poinDidapat
            ]);

            foreach ($cart as $item) {
                DetailPembelian::create([
                    'pembelian_id' => $pembelian->id,
                    'product_id'   => $item['product_id'],
                    'jumlah'       => $item['jumlah'],
                    'harga_satuan' => $item['harga'],
                    'subtotal'     => $item['subtotal']
                ]);
                Product::find($item['product_id'])->decrement('stok', $item['jumlah']);
            }

            DB::commit();
            session()->forget(['cart', 'pembeli']);

            return redirect()->route('petugas.pembelian.struk', $pembelian->id);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function struk(Pembelian $pembelian)
    {
        $pembelian->load(['detailPembelians.product', 'member']);
        return view('petugas.pembelian.struk', compact('pembelian'));
    }

    public function addToCart(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
        $cart    = session('cart', []);
        $id      = $product->id;

        if (isset($cart[$id])) {
            if ($cart[$id]['jumlah'] < $product->stok) {
                $cart[$id]['jumlah']++;
                $cart[$id]['subtotal'] = $cart[$id]['jumlah'] * $product->harga;
            }
        } else {
            $cart[$id] = [
                'product_id' => $id,
                'nama'       => $product->nama_produk,
                'harga'      => $product->harga,
                'jumlah'     => 1,
                'subtotal'   => $product->harga,
                'stok'       => $product->stok
            ];
        }

        session(['cart' => $cart]);
        return response()->json(['success' => true, 'cart' => $cart]);
    }

    public function removeFromCart(Request $request)
    {
        $cart = session('cart', []);
        $id   = $request->product_id;

        if (isset($cart[$id])) {
            if ($cart[$id]['jumlah'] > 1) {
                $cart[$id]['jumlah']--;
                $cart[$id]['subtotal'] = $cart[$id]['jumlah'] * $cart[$id]['harga'];
            } else {
                unset($cart[$id]);
            }
        }

        session(['cart' => $cart]);
        return response()->json(['success' => true, 'cart' => $cart]);
    }

    public function export()
    {
        $pembelians = Pembelian::with(['user', 'member', 'detailPembelians.product'])->latest()->get();
        $filename   = 'rekap_pembelian_' . date('Y-m-d') . '.xls';
        $content    = view('exports.pembelian', compact('pembelians'))->render();

        return response($content, 200, [
            'Content-Type'        => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}