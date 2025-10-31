<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Insert default categories
        $categories = [
            [
                'name' => 'Smartphone',
                'description' => 'Berbagai jenis smartphone dan handphone terbaru',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Laptop',
                'description' => 'Laptop dan notebook untuk berbagai kebutuhan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Aksesoris',
                'description' => 'Aksesoris elektronik seperti charger, case, dll',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Audio',
                'description' => 'Perangkat audio seperti headphone, speaker, dll',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Komponen PC',
                'description' => 'Komponen komputer dan peripheral',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('categories')->insert($categories);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
