<?php

// Script untuk mengisi frontend controllers

$controllers = [
    'VillageProfileController' => '<?php

namespace App\Http\Controllers;

use App\Models\VillageProfile;
use Illuminate\Http\Request;

class VillageProfileController extends Controller
{
    public function index()
    {
        $profile = VillageProfile::first();
        return view("village-profile.index", compact("profile"));
    }

    public function history()
    {
        $profile = VillageProfile::first();
        return view("village-profile.history", compact("profile"));
    }

    public function visionMission()
    {
        $profile = VillageProfile::first();
        return view("village-profile.vision-mission", compact("profile"));
    }

    public function organization()
    {
        $profile = VillageProfile::first();
        return view("village-profile.organization", compact("profile"));
    }
}',

    'VillageStatisticController' => '<?php

namespace App\Http\Controllers;

use App\Models\VillageStatistic;
use Illuminate\Http\Request;

class VillageStatisticController extends Controller
{
    public function index()
    {
        $statistics = VillageStatistic::all()->groupBy("category");
        return view("village-statistics.index", compact("statistics"));
    }
}',

    'NewsController' => '<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::where("status", "published")->with("category", "user");
        
        if ($request->category) {
            $query->whereHas("category", function($q) use ($request) {
                $q->where("slug", $request->category);
            });
        }
        
        if ($request->search) {
            $query->where("title", "like", "%" . $request->search . "%");
        }
        
        $news = $query->latest("published_at")->paginate(12);
        $categories = NewsCategory::all();
        
        return view("news.index", compact("news", "categories"));
    }

    public function show($slug)
    {
        $news = News::where("slug", $slug)
            ->where("status", "published")
            ->with("category", "user")
            ->firstOrFail();
        
        // Increment views
        $news->increment("views");
        
        $relatedNews = News::where("status", "published")
            ->where("id", "!=", $news->id)
            ->where("category_id", $news->category_id)
            ->latest("published_at")
            ->take(4)
            ->get();
        
        return view("news.show", compact("news", "relatedNews"));
    }
}',

    'GalleryController' => '<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = Gallery::query();
        
        if ($request->album) {
            $query->where("album", $request->album);
        }
        
        if ($request->type) {
            $query->where("type", $request->type);
        }
        
        $galleries = $query->latest()->paginate(12);
        $albums = Gallery::distinct()->pluck("album")->filter();
        
        return view("gallery.index", compact("galleries", "albums"));
    }

    public function show($id)
    {
        $gallery = Gallery::findOrFail($id);
        return view("gallery.show", compact("gallery"));
    }
}',

    'VillagePotentialController' => '<?php

namespace App\Http\Controllers;

use App\Models\VillagePotential;
use App\Models\PotentialCategory;
use Illuminate\Http\Request;

class VillagePotentialController extends Controller
{
    public function index(Request $request)
    {
        $query = VillagePotential::where("status", "published")->with("category");
        
        if ($request->category) {
            $query->whereHas("category", function($q) use ($request) {
                $q->where("slug", $request->category);
            });
        }
        
        $potentials = $query->latest()->paginate(12);
        $categories = PotentialCategory::all();
        
        return view("village-potentials.index", compact("potentials", "categories"));
    }

    public function show($slug)
    {
        $potential = VillagePotential::where("slug", $slug)
            ->where("status", "published")
            ->with("category")
            ->firstOrFail();
        
        return view("village-potentials.show", compact("potential"));
    }
}',

    'LetterRequestController' => '<?php

namespace App\Http\Controllers;

use App\Models\LetterRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LetterRequestController extends Controller
{
    public function index()
    {
        return view("letter-requests.index");
    }

    public function create()
    {
        return view("letter-requests.create");
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            "letter_type" => "required|in:domisili,usaha,keterangan,pengantar,lainnya",
            "applicant_name" => "required|string|max:255",
            "applicant_nik" => "required|string|max:16",
            "applicant_phone" => "required|string|max:15",
            "applicant_address" => "required|string",
            "purpose" => "required|string",
            "additional_data" => "nullable|array"
        ]);

        $validated["request_number"] = "REQ-" . date("Ymd") . "-" . Str::random(6);
        
        $letterRequest = LetterRequest::create($validated);
        
        return redirect()->route("letter-requests.show", $letterRequest->request_number)
            ->with("success", "Pengajuan surat berhasil dikirim!");
    }

    public function show($requestNumber)
    {
        $letterRequest = LetterRequest::where("request_number", $requestNumber)->firstOrFail();
        return view("letter-requests.show", compact("letterRequest"));
    }

    public function track()
    {
        return view("letter-requests.track");
    }

    public function checkStatus(Request $request)
    {
        $request->validate([
            "request_number" => "required|string",
            "applicant_nik" => "required|string"
        ]);

        $letterRequest = LetterRequest::where("request_number", $request->request_number)
            ->where("applicant_nik", $request->applicant_nik)
            ->first();

        if (!$letterRequest) {
            return back()->with("error", "Data tidak ditemukan!");
        }

        return view("letter-requests.status", compact("letterRequest"));
    }
}',

    'AgendaController' => '<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index()
    {
        $upcomingAgendas = Agenda::where("start_date", ">=", now())
            ->where("status", "scheduled")
            ->orderBy("start_date")
            ->paginate(10);
        
        $pastAgendas = Agenda::where("start_date", "<", now())
            ->whereIn("status", ["completed", "cancelled"])
            ->orderBy("start_date", "desc")
            ->paginate(10);
        
        return view("agendas.index", compact("upcomingAgendas", "pastAgendas"));
    }

    public function show($id)
    {
        $agenda = Agenda::findOrFail($id);
        return view("agendas.show", compact("agenda"));
    }
}',

    'ContactController' => '<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\VillageProfile;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $profile = VillageProfile::first();
        return view("contact.index", compact("profile"));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            "name" => "required|string|max:255",
            "email" => "nullable|email|max:255",
            "phone" => "nullable|string|max:15",
            "subject" => "required|string|max:255",
            "message" => "required|string",
            "type" => "required|in:contact,complaint,suggestion"
        ]);

        Contact::create($validated);

        return back()->with("success", "Pesan Anda berhasil dikirim! Terima kasih.");
    }
}'
];

foreach ($controllers as $controllerName => $content) {
    $controllerPath = "app/Http/Controllers/{$controllerName}.php";
    file_put_contents($controllerPath, $content);
    echo "Updated {$controllerName}\n";
}

echo "All frontend controllers updated successfully!\n";

