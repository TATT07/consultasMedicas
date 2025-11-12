namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'documento',
        'telefono',
        'correo',
        'direccion',
        'foto',
        'historial_medico',
    ];

    public function citas()
    {
        return $this->hasMany(Cita::class);
    }
}
