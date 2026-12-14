<?php
namespace App\Http\Controllers;
use App\Models\JadwalKereta;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JadwalKeretaController extends Controller
{
    public function beranda(Request $r) {
        $q = trim((string) $r->query('q'));
        $jadwal = JadwalKereta::when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('nama_kereta', 'like', "%$q%")
                ->orWhere('stasiun_awal', 'like', "%$q%")
                ->orWhere('stasiun_tujuan', 'like', "%$q%")))
            ->orderBy('waktu_keberangkatan')->paginate(9)->withQueryString();
        return view('beranda', compact('jadwal', 'q'));
    }

    public function index() {
        return view('jadwal.index', ['jadwal' => JadwalKereta::orderBy('waktu_keberangkatan')->get()]);
    }

    public function create() { return view('jadwal.form', ['jadwal' => new JadwalKereta]); }

    public function store(Request $r) {
        $data = $this->validasi($r, true);
        $data['gambar'] = $r->file('gambar')->store('kereta', 'public');
        JadwalKereta::create($data);
        return redirect()->route('jadwal.index')->with('sukses', 'Jadwal ditambahkan.');
    }

    public function show(JadwalKereta $jadwal) { return view('jadwal.show', compact('jadwal')); }

    public function edit(JadwalKereta $jadwal) { return view('jadwal.form', compact('jadwal')); }

    public function update(Request $r, JadwalKereta $jadwal) {
        $data = $this->validasi($r, false);
        if ($r->hasFile('gambar')) {
            $lama = $jadwal->gambar;
            $data['gambar'] = $r->file('gambar')->store('kereta', 'public');
            Storage::disk('public')->delete($lama);
        }
        $jadwal->update($data);
        return redirect()->route('jadwal.index')->with('sukses', 'Jadwal diperbarui.');
    }

    public function destroy(JadwalKereta $jadwal) {
        Storage::disk('public')->delete($jadwal->gambar);
        $jadwal->delete();
        return redirect()->route('jadwal.index')->with('sukses', 'Jadwal dihapus.');
    }

    public function pdf() {
        $jadwal = JadwalKereta::orderBy('waktu_keberangkatan')->get();
        return Pdf::loadView('jadwal.pdf', compact('jadwal'))
            ->setPaper('a4', 'landscape')->download('laporan-jadwal-kereta.pdf');
    }

    private function validasi(Request $r, bool $baru): array {
        return $r->validate([
            'gambar' => [$baru ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'nama_kereta' => 'required|string|max:100',
            'stasiun_awal' => 'required|string|max:100',
            'stasiun_tujuan' => 'required|string|max:100|different:stasiun_awal',
            'waktu_keberangkatan' => 'required|date',
            'waktu_kedatangan' => 'required|date|after:waktu_keberangkatan',
        ], [
            'required' => ':attribute wajib diisi.',
            'image' => 'File harus berupa gambar.',
            'mimes' => 'Gambar harus JPG atau PNG.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'max' => ':attribute terlalu panjang.',
            'different' => 'Stasiun tujuan harus berbeda dari stasiun awal.',
            'after' => 'Waktu kedatangan harus setelah waktu keberangkatan.',
        ]);
    }
}
