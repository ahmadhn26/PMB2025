namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class PhotoController extends Controller
{
    public function show($filename)
    {
        $path = storage_path('/app/public/foto/' . $filename);

        if (!Storage::exists('/public/foto/' . $filename)) {
            abort(404);
        }

        return response()->file($path);
    }
}