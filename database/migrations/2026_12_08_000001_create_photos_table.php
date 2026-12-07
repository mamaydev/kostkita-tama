<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unsignedBigInteger('property_id')->nullable();
            $table->unsignedBigInteger('room_id')->nullable();
            $table->string('path');
            $table->string('mime_type', 64)->default('image/webp');
            $table->unsignedBigInteger('size_bytes');
            $table->unsignedInteger('width');
            $table->unsignedInteger('height');
            $table->string('original_filename');
            $table->boolean('is_cover')->default(false);
            $table->timestampsTz();

            $table->unique(['tenant_id', 'id'], 'photos_tenant_id_unique');
            $table->index(['tenant_id', 'property_id'], 'photos_property_idx');
            $table->index(['tenant_id', 'room_id'], 'photos_room_idx');
            $table->foreign(['tenant_id', 'property_id'], 'photos_property_fk')
                ->references(['tenant_id', 'id'])->on('properties')->restrictOnDelete();
            $table->foreign(['tenant_id', 'room_id'], 'photos_room_fk')
                ->references(['tenant_id', 'id'])->on('rooms')->restrictOnDelete();
        });

        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            DB::statement("CREATE TRIGGER photos_parent_invariants_insert BEFORE INSERT ON photos WHEN ((NEW.property_id IS NOT NULL) + (NEW.room_id IS NOT NULL)) != 1 BEGIN SELECT RAISE(ABORT, 'invalid photo parent'); END");
            DB::statement("CREATE TRIGGER photos_parent_invariants_update BEFORE UPDATE ON photos WHEN ((NEW.property_id IS NOT NULL) + (NEW.room_id IS NOT NULL)) != 1 BEGIN SELECT RAISE(ABORT, 'invalid photo parent'); END");
            DB::statement('CREATE UNIQUE INDEX photos_property_cover_unique ON photos (property_id) WHERE is_cover = 1 AND property_id IS NOT NULL');
            DB::statement('CREATE UNIQUE INDEX photos_room_cover_unique ON photos (room_id) WHERE is_cover = 1 AND room_id IS NOT NULL');
        } else {
            DB::statement('ALTER TABLE photos ADD CONSTRAINT photos_parent_check CHECK (num_nonnulls(property_id, room_id) = 1)');
            DB::statement('CREATE UNIQUE INDEX photos_property_cover_unique ON photos (property_id) WHERE is_cover AND property_id IS NOT NULL');
            DB::statement('CREATE UNIQUE INDEX photos_room_cover_unique ON photos (room_id) WHERE is_cover AND room_id IS NOT NULL');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('photos');
    }
};
