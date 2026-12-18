<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('image')->nullable();
            $table->string('short_description', 500)->nullable();
            $table->longText('description')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('application_product', function (Blueprint $table) {
            $table->foreignId('application_id')->constrained('applications')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->primary(['application_id', 'product_id']);
        });

        DB::table('applications')->insert([
            [
                'title' => 'Induction Melting',
                'slug' => 'induction-melting',
                'short_description' => 'Efficient, clean melting of ferrous and non-ferrous metals with precise temperature control.',
                'description' => "What is induction melting?\n\nIt is a cost-effective and energy-efficient method of raising the temperature of a metal to its melting point and holding that temperature to perform metallurgical processes such as smelting, alloying, mixing and casting.\n\nWhen a large AC current flows through a heating coil wound into a ring or other shape (usually made of copper tube), a strong magnetic flux with instantly changing polarity is generated. When the metal is placed inside the coil, the flux penetrates the charge and induces large eddy currents. The electrical resistance of the metal converts this current into Joule heat, raising the temperature rapidly and melting the material.\n\nInduction Melting Furnace Types\n\nKGPS intermediate frequency induction furnace — uses a KGPS power supply and is suitable for large-capacity iron, stainless steel and steelmaking furnaces.\n\nIGBT intermediate frequency induction furnace — uses an IGBT power supply with electrical efficiency above 90%, making it ideal for smaller aluminum, copper and zinc melting furnaces.",
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Induction Heating',
                'slug' => 'induction-heating',
                'short_description' => 'Fast, localized heating for forging, forming, hardening and heat treatment of metal parts.',
                'description' => "Induction heating is a non-contact process that heats conductive materials using electromagnetic induction. A high-frequency alternating current passes through a coil, creating a rapidly changing magnetic field that induces eddy currents inside the workpiece.\n\nBecause heat is generated inside the part itself, heating is extremely fast, clean and precisely controllable. Temperature can be held within tight limits, improving product consistency while reducing scale and decarburization.\n\nTypical uses include billet heating before forging, steel slab and pipe heating, surface hardening, brazing, shrink fitting and pre-heating before welding.",
                'is_active' => true,
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => '3LPE Pipe Coating Line',
                'slug' => '3lpe-pipe-coating-line',
                'short_description' => 'Complete three-layer polyethylene anti-corrosion coating lines for steel pipelines.',
                'description' => "The 3LPE (three-layer polyethylene) pipeline anticorrosion production line applies a durable protective coating to steel pipes used in oil, gas and water transmission.\n\nThe system consists of pipe cleaning, pre-heating, epoxy powder coating, adhesive application, polyethylene extrusion, cooling and final inspection. Induction heating brings the pipe to the correct temperature before coating, ensuring strong adhesion and a long service life.",
                'is_active' => true,
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('application_product');
        Schema::dropIfExists('applications');
    }
};
