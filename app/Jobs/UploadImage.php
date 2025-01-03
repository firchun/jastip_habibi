<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use App\Models\OrderFoto;
use App\Models\Carton;
use App\Models\Orderstatus;
use App\Models\ProofPayment;

use Storage;

class UploadImage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $foto_name;
    private $img_data;
    private $table;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(String $foto_name, String $img_data, String $table)
    {
        //
        $this->foto_name = $foto_name;
        $this->img_data = $img_data;
        $this->table = $table;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //

        $img = str_replace(' ', '+', $this->img_data);
        $img_data = base64_decode($this->img_data);

        //
        try {

            // store image to the google drive

            Storage::disk('google')->put($this->foto_name, $img_data, 'public');
            $url = Storage::disk('google')->url($this->foto_name);

            // update table

            if($this->table == 'order_fotos') {

                OrderFoto::where('foto', $this->foto_name)->limit(1)->update(array('foto_url' => $url));

            } elseif($this->table == 'cartons') {

                Carton::where('foto', $this->foto_name)->limit(1)->update(array('foto_url' => $url));

            } elseif($this->table == 'order_status') {

                // foto
                Orderstatus::where('foto', $this->foto_name)->update(array('foto_url' => $url));

                // foto2
                Orderstatus::where('foto2', $this->foto_name)->update(array('foto2_url' => $url));
            
            } elseif($this->table == 'proof_payments') {

                // foto
                ProofPayment::where('foto', $this->foto_name)->update(array('foto_url' => $url));

                
            }

        } catch (\Exception $e) {

            // if store to the google drive error, put in the server storage

            $file = 'img/fotos/' . $this->foto_name;

            if (file_put_contents($file, $img_data)) {
                $message = 'Foto gagal disimpan';
            }
            //  $file = 'img/fotos/' . $this->foto_name;

            // if (file_put_contents($file, $img_data)) {
            //     $message = 'Foto disimpan di server lokal karena kesalahan saat menyimpan ke Google Drive';
            // } else {
            //     $message = 'Foto gagal disimpan baik di Google Drive maupun server lokal';
            // }
    
            // // Log error message
            // \Log::error($e->getMessage());

        }

        
    }
}
