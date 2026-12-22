<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Voorbeeldsites voor klanten op een subdomein met code. Alleen een nieuwe tabel. */
return new class extends Migration
{
	public function up(): void
	{
		Schema::create('voorbeeldsites', function (Blueprint $t) {
			$t->id();
			$t->string('naam', 120);
			$t->string('map', 60);
			$t->string('subdomein', 63)->unique();
			$t->boolean('actief')->default(true);
			$t->date('geldig_tot')->nullable();
			$t->timestamps();
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('voorbeeldsites');
	}
};
