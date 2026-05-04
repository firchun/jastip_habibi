<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use App\Models\OrderFoto;
use App\Models\Carton;
use App\Models\Orderstatus;
use App\Models\ProofPayment;

class ImageUploadController extends Controller
{
    public function pendingImages()
    {
        $pending = [];

        // order_fotos
        $orderFotos = OrderFoto::whereNull('foto_url')
            ->orWhere('foto_url', '')
            ->get();
        foreach ($orderFotos as $item) {
            $pending[] = [
                'id' => $item->id,
                'table' => 'order_fotos',
                'foto_name' => $item->foto,
                'local_path' => 'img/fotos/' . $item->foto,
                'file_exists' => file_exists('img/fotos/' . $item->foto),
            ];
        }

        // cartons
        $cartons = Carton::whereNull('foto_url')
            ->orWhere('foto_url', '')
            ->whereNotNull('foto')
            ->where('foto', '!=', '')
            ->get();
        foreach ($cartons as $item) {
            $pending[] = [
                'id' => $item->id,
                'table' => 'cartons',
                'foto_name' => $item->foto,
                'local_path' => 'img/fotos/' . $item->foto,
                'file_exists' => file_exists('img/fotos/' . $item->foto),
            ];
        }

        // order_status (foto)
        $orderStatusFoto = Orderstatus::whereNull('foto_url')
            ->orWhere('foto_url', '')
            ->whereNotNull('foto')
            ->where('foto', '!=', '')
            ->get();
        foreach ($orderStatusFoto as $item) {
            $pending[] = [
                'id' => $item->id,
                'table' => 'order_status',
                'foto_name' => $item->foto,
                'local_path' => 'img/fotos/' . $item->foto,
                'file_exists' => file_exists('img/fotos/' . $item->foto),
            ];
        }

        // order_status (foto2)
        $orderStatusFoto2 = Orderstatus::whereNull('foto2_url')
            ->orWhere('foto2_url', '')
            ->whereNotNull('foto2')
            ->where('foto2', '!=', '')
            ->get();
        foreach ($orderStatusFoto2 as $item) {
            $pending[] = [
                'id' => $item->id,
                'table' => 'order_status_foto2',
                'foto_name' => $item->foto2,
                'local_path' => 'img/fotos/' . $item->foto2,
                'file_exists' => file_exists('img/fotos/' . $item->foto2),
            ];
        }

        // proof_payments
        $proofPayments = ProofPayment::whereNull('foto_url')
            ->orWhere('foto_url', '')
            ->whereNotNull('foto')
            ->where('foto', '!=', '')
            ->get();
        foreach ($proofPayments as $item) {
            $pending[] = [
                'id' => $item->id,
                'table' => 'proof_payments',
                'foto_name' => $item->foto,
                'local_path' => 'img/fotos/' . $item->foto,
                'file_exists' => file_exists('img/fotos/' . $item->foto),
            ];
        }

        return response()->json([
            'success' => true,
            'total' => count($pending),
            'data' => $pending,
        ]);
    }

    public function uploadToGoogle(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'table' => 'required|string',
            'foto_name' => 'required|string',
        ]);

        $id = $request->input('id');
        $table = $request->input('table');
        $fotoName = $request->input('foto_name');
        $localPath = 'img/fotos/' . $fotoName;

        if (!file_exists($localPath)) {
            return response()->json([
                'success' => false,
                'message' => 'File tidak ditemukan di server: ' . $localPath,
                'data' => ['foto_name' => $fotoName, 'table' => $table],
            ], 404);
        }

        $imgData = file_get_contents($localPath);
        if ($imgData === false) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membaca file: ' . $localPath,
                'data' => ['foto_name' => $fotoName, 'table' => $table],
            ], 500);
        }

        try {
            Storage::disk('google')->put($fotoName, $imgData, 'public');
            $url = Storage::disk('google')->url($fotoName);

            $this->updateDatabase($table, $fotoName, $url, $id);

            if (file_exists($localPath)) {
                unlink($localPath);
            }

            return response()->json([
                'success' => true,
                'message' => 'Berhasil upload ke Google Drive',
                'data' => [
                    'foto_name' => $fotoName,
                    'table' => $table,
                    'url' => $url,
                ],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal upload ke Google Drive: ' . $e->getMessage(),
                'data' => ['foto_name' => $fotoName, 'table' => $table],
            ], 500);
        }
    }

    private function updateDatabase($table, $fotoName, $url, $id)
    {
        if ($table === 'order_fotos') {
            OrderFoto::where('foto', $fotoName)->limit(1)->update(['foto_url' => $url]);

        } elseif ($table === 'cartons') {
            Carton::where('foto', $fotoName)->limit(1)->update(['foto_url' => $url]);

        } elseif ($table === 'order_status') {
            Orderstatus::where('foto', $fotoName)->update(['foto_url' => $url]);

        } elseif ($table === 'order_status_foto2') {
            Orderstatus::where('foto2', $fotoName)->update(['foto2_url' => $url]);

        } elseif ($table === 'proof_payments') {
            ProofPayment::where('foto', $fotoName)->update(['foto_url' => $url]);
        }
    }
}
