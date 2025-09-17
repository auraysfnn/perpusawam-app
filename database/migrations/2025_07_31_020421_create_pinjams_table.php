<?php

use App\Models\Buku;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pinjams', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class);
            $table->foreignIdFor(Buku::class);
            $table->date('tgl_pinjam')->nullable();
            $table->date('tgl_kembali')->nullable();
            $table->enum('status', ['pinjam', 'kembali'])->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pinjams');
    }
};




// <!-- const express = require('express');
// const bodyParser = require('body-parser');
// const cors = require('cors');

// const app = express();
// const PORT = 3000;

// app.use(cors());
// app.use(bodyParser.json());

// let absensi = [];

// app.post('/absensi', (req, res) => {
//     const { nama } = req.body;
//     absensi.push({ nama: nama, waktu: new Date() });
//     res.json({ message: `Absen berhasil untuk ${nama}` });
// });

// app.get('/absensi', (req, res) => {
//     res.json(absensi);
// });

// app.listen(PORT, () => {
//     console.log(`Server berjalan di http://localhost:${PORT}`);
// }); -->
