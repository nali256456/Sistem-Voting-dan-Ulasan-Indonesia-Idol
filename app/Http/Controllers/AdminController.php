<?php

namespace App\Http\Controllers;

use App\Models\Contestant;
use App\Models\Review;
use App\Models\User;
use App\Models\Vote;
use App\Models\VotingSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // ==================== DASHBOARD ====================

    public function dashboard()
    {
        $stats = [
            'total_voters'      => User::where('role', 'voter')->count(),
            'total_contestants' => Contestant::where('is_active', true)->count(),
            'total_votes'       => Vote::count(),
            'votes_today'       => Vote::whereDate('vote_date', today())->count(),
            'pending_reviews'   => Review::where('status', 'pending')->count(),
            'total_reviews'     => Review::where('status', 'approved')->count(),
        ];

        $topContestants = Contestant::where('is_active', true)
            ->orderByDesc('vote_count')
            ->take(5)
            ->get();

        $recentVotes = Vote::with(['user', 'contestant'])
            ->latest()
            ->take(10)
            ->get();

        $votingStatus = VotingSetting::statusLabel();
        $votingOpen   = VotingSetting::isVotingOpen();

        return view('admin.dashboard', compact('stats', 'topContestants', 'recentVotes', 'votingStatus', 'votingOpen'));
    }

    // ==================== CONTESTANTS ====================

    public function contestants()
    {
        $contestants = Contestant::withCount(['votes', 'reviews'])
            ->orderByDesc('vote_count')
            ->get();

        return view('admin.contestants.index', compact('contestants'));
    }

    public function createContestant()
    {
        return view('admin.contestants.create');
    }

    public function storeContestant(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:100',
            'origin'    => 'required|string|max:100',
            'age'       => 'required|integer|min:15|max:35',
            'bio'       => 'nullable|string|max:1000',
            'instagram' => 'nullable|string|max:50',
            'photo'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('photo');
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('contestants', 'public');
        }
        Contestant::create($data);

        return redirect()->route('admin.contestants')->with('success', 'Kontestan berhasil ditambahkan!');
    }

    public function editContestant(Contestant $contestant)
    {
        return view('admin.contestants.edit', compact('contestant'));
    }

    public function updateContestant(Request $request, Contestant $contestant)
    {
        $request->validate([
            'name'      => 'required|string|max:100',
            'origin'    => 'required|string|max:100',
            'age'       => 'required|integer|min:15|max:35',
            'bio'       => 'nullable|string|max:1000',
            'instagram' => 'nullable|string|max:50',
            'photo'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('photo');
        if ($request->hasFile('photo')) {
            if ($contestant->photo) Storage::disk('public')->delete($contestant->photo);
            $data['photo'] = $request->file('photo')->store('contestants', 'public');
        }
        $contestant->update($data);

        return redirect()->route('admin.contestants')->with('success', 'Data kontestan berhasil diperbarui!');
    }

    public function deleteContestant(Contestant $contestant)
    {
        if ($contestant->photo) Storage::disk('public')->delete($contestant->photo);
        $contestant->delete();
        return redirect()->route('admin.contestants')->with('success', 'Kontestan berhasil dihapus.');
    }

    public function toggleContestant(Contestant $contestant)
    {
        $contestant->update(['is_active' => !$contestant->is_active]);
        $status = $contestant->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Kontestan berhasil $status.");
    }

    // ==================== REVIEWS ====================

    public function reviews()
    {
        $reviews = Review::with(['user', 'contestant'])->latest()->paginate(15);
        return view('admin.reviews.index', compact('reviews'));
    }

    public function approveReview(Review $review)
    {
        $review->update(['status' => 'approved']);
        return back()->with('success', 'Ulasan berhasil disetujui.');
    }

    public function rejectReview(Review $review)
    {
        $review->update(['status' => 'rejected']);
        return back()->with('success', 'Ulasan berhasil ditolak.');
    }

    public function deleteReview(Review $review)
    {
        $review->delete();
        return back()->with('success', 'Ulasan berhasil dihapus.');
    }

    // ==================== VOTERS ====================

    public function voters()
    {
        $voters = User::where('role', 'voter')
            ->withCount(['votes', 'reviews'])
            ->latest()
            ->paginate(15);
        return view('admin.voters.index', compact('voters'));
    }

    public function deleteVoter(User $user)
    {
        if ($user->isAdmin()) return back()->with('error', 'Tidak bisa menghapus akun admin.');
        $user->delete();
        return back()->with('success', 'Akun pemirsa berhasil dihapus.');
    }

    // ==================== RESET PASSWORD PEMIRSA ====================

    public function resetVoterPassword(User $user)
    {
        if ($user->isAdmin()) return back()->with('error', 'Tidak bisa reset password admin.');

        $user->update([
            'password' => Hash::make('password123'),
        ]);

        return back()->with('success', 'Password pemirsa ' . $user->name . ' berhasil direset ke "password123".');
    }

    // ==================== VOTES ====================

    public function votes()
    {
        $votes = Vote::with(['user', 'contestant'])->latest()->paginate(20);
        return view('admin.votes.index', compact('votes'));
    }

    public function resetVotes()
    {
        Vote::truncate();
        Contestant::query()->update(['vote_count' => 0]);
        return back()->with('success', 'Semua data voting berhasil direset!');
    }

    // ==================== VOTING SETTINGS ====================

    public function votingSettings()
    {
        $settings = [
            'voting_open'  => VotingSetting::get('voting_open', '1'),
            'voting_start' => VotingSetting::get('voting_start'),
            'voting_end'   => VotingSetting::get('voting_end'),
            'voting_note'  => VotingSetting::get('voting_note', ''),
        ];
        $isOpen      = VotingSetting::isVotingOpen();
        $statusLabel = VotingSetting::statusLabel();

        // Ambil nama admin yang terakhir update dari kolom user_id (ini fk dri user ke votting_setting)
        $lastUpdated = VotingSetting::whereNotNull('user_id')->first();
        $adminName   = $lastUpdated?->updatedBy?->name;

        return view('admin.settings.voting', compact('settings', 'isOpen', 'statusLabel', 'adminName'));
    }

    public function updateVotingSettings(Request $request)
    {
        $request->validate([
            'voting_open'  => 'required|in:0,1',
            'voting_start' => 'nullable|date',
            'voting_end'   => 'nullable|date|after_or_equal:voting_start',
            'voting_note'  => 'nullable|string|max:300',
        ], [
            'voting_end.after_or_equal' => 'Tanggal berakhir harus setelah tanggal mulai.',
        ]);

        VotingSetting::set('voting_open',  $request->voting_open);
        VotingSetting::set('voting_start', $request->voting_start);
        VotingSetting::set('voting_end',   $request->voting_end);
        VotingSetting::set('voting_note',  $request->voting_note ?? '');

        // Update kolom updated_by langsung di semua baris
        VotingSetting::query()->update(['user_id' => Auth::id()]);

        return back()->with('success', 'Pengaturan voting berhasil disimpan!');
    }
}