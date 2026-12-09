<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tickets en klantportaal van Beter Geregeld ICT (december 2026).
 *
 * - portal_clients: klantbedrijven van de ICT-dienstverlening (niet te verwarren met tenants
 *   van de SaaS-tools). Optioneel gekoppeld aan een relatie in de eigen boekhouding, zodat het
 *   portaal facturen kan tonen.
 * - portal_contacts: personen bij een klant die mogen inloggen en meldingen doen.
 * - portal_login_codes: eenmalige inlogcodes per e-mail (gehasht, 15 minuten geldig).
 * - tickets, ticket_messages, ticket_attachments: meldingen van het contactformulier en het portaal.
 * - portal_services: diensten en contracten die een klant in het portaal ziet.
 *
 * Alleen nieuwe tabellen, niets bestaands wordt aangepast: veilig naast de rest van de app.
 */
return new class extends Migration
{
	public function up(): void
	{
		Schema::create('portal_clients', function (Blueprint $t) {
			$t->id();
			$t->string('name', 190);
			$t->string('address', 255)->nullable();
			$t->string('invoice_email', 190)->nullable();
			$t->unsignedBigInteger('bookkeeping_relation_id')->nullable()->index();
			$t->text('notes')->nullable();
			$t->boolean('active')->default(true);
			$t->timestamps();
		});

		Schema::create('portal_contacts', function (Blueprint $t) {
			$t->id();
			$t->foreignId('portal_client_id')->constrained('portal_clients')->cascadeOnDelete();
			$t->string('name', 120);
			$t->string('email', 190)->unique();
			$t->string('phone', 60)->nullable();
			$t->string('role', 30)->default('meldingen'); // beheerder | meldingen | facturen
			$t->boolean('active')->default(true);
			$t->timestamp('last_login_at')->nullable();
			$t->timestamps();
		});

		Schema::create('portal_login_codes', function (Blueprint $t) {
			$t->id();
			$t->foreignId('portal_contact_id')->constrained('portal_contacts')->cascadeOnDelete();
			$t->string('code_hash', 255);
			$t->unsignedTinyInteger('attempts')->default(0);
			$t->timestamp('expires_at');
			$t->timestamp('used_at')->nullable();
			$t->string('ip', 45)->nullable();
			$t->timestamps();
			$t->index(['portal_contact_id', 'expires_at']);
		});

		Schema::create('tickets', function (Blueprint $t) {
			$t->id();
			$t->string('number', 20)->unique(); // BG-1001
			$t->foreignId('portal_client_id')->nullable()->constrained('portal_clients')->nullOnDelete();
			$t->foreignId('portal_contact_id')->nullable()->constrained('portal_contacts')->nullOnDelete();
			$t->string('name', 120);
			$t->string('email', 190)->index();
			$t->string('company', 190)->nullable();
			$t->string('phone', 60)->nullable();
			$t->string('kind', 30)->default('storing');
			$t->string('priority', 20)->default('normaal');
			$t->string('subject', 190);
			$t->string('subject_system', 190)->nullable();
			$t->string('status', 30)->default('nieuw')->index();
			$t->string('assigned_to', 120)->nullable();
			$t->string('source', 20)->default('website'); // website | portaal | medewerker
			$t->string('ip', 45)->nullable();
			$t->string('user_agent', 255)->nullable();
			$t->timestamp('closed_at')->nullable();
			$t->timestamps();
		});

		Schema::create('ticket_messages', function (Blueprint $t) {
			$t->id();
			$t->foreignId('ticket_id')->constrained('tickets')->cascadeOnDelete();
			$t->string('author_type', 20); // klant | medewerker
			$t->string('author_name', 120);
			$t->text('body');
			$t->boolean('internal')->default(false); // interne notitie, niet zichtbaar voor de klant
			$t->timestamps();
		});

		Schema::create('ticket_attachments', function (Blueprint $t) {
			$t->id();
			$t->foreignId('ticket_id')->constrained('tickets')->cascadeOnDelete();
			$t->foreignId('ticket_message_id')->nullable()->constrained('ticket_messages')->nullOnDelete();
			$t->string('path', 255);
			$t->string('original_name', 190);
			$t->string('mime', 120)->nullable();
			$t->unsignedInteger('size')->default(0);
			$t->timestamps();
		});

		Schema::create('portal_services', function (Blueprint $t) {
			$t->id();
			$t->foreignId('portal_client_id')->constrained('portal_clients')->cascadeOnDelete();
			$t->string('name', 190);
			$t->string('note', 255)->nullable();
			$t->string('kind', 40)->nullable(); // Onderhoud | Hosting | Beheer | Licentie
			$t->date('since')->nullable();
			$t->date('renews_on')->nullable();
			$t->string('status', 30)->default('actief'); // actief | opgezegd | beeindigd
			$t->timestamps();
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('portal_services');
		Schema::dropIfExists('ticket_attachments');
		Schema::dropIfExists('ticket_messages');
		Schema::dropIfExists('tickets');
		Schema::dropIfExists('portal_login_codes');
		Schema::dropIfExists('portal_contacts');
		Schema::dropIfExists('portal_clients');
	}
};
