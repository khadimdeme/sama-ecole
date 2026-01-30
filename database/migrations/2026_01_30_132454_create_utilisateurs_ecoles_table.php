use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('utilisateurs_ecoles', function (Blueprint $table) {

            // UUID auto-généré par Postgres
            $table->uuid('id')
                ->primary()
                ->default(DB::raw('gen_random_uuid()'));

            // FK vers utilisateurs (UUID)
            $table->uuid('utilisateur_id');

            // FK vers ecoles (UUID)
            $table->uuid('ecole_id');

            $table->enum('role', ['admin', 'comptable', 'secretaire']);
            $table->boolean('actif')->default(true);

            // SQL n’a que created_at
            $table->timestampTz('created_at')->default(DB::raw('now()'));

            // contraintes
            $table->unique(['utilisateur_id', 'ecole_id']);

            $table->foreign('utilisateur_id')
                ->references('id')
                ->on('utilisateurs')
                ->cascadeOnDelete();

            $table->foreign('ecole_id')
                ->references('id')
                ->on('ecoles')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('utilisateurs_ecoles');
    }
};