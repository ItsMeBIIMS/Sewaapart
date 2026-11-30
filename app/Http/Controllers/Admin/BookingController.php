<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookingController extends Controller
{
    public function index(): View
    {
        $bookings = Booking::with('apartment')->latest()->paginate(15);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function export(): StreamedResponse
    {
        $fileName = 'pemesanan_apartemen_sewaapart_'.date('Y-m-d_His').'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');

            // UTF-8 BOM so Microsoft Excel & Google Sheets display characters correctly
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'No',
                'ID Pemesanan',
                'Tanggal Masuk',
                'Nama Penyewa',
                'Email',
                'Nomor Telepon',
                'Apartemen',
                'Tipe',
                'Harga Sewa (Rp/Bulan)',
                'Jangka Sewa',
                'Status',
                'Pesan / Catatan',
            ]);

            $bookings = Booking::with('apartment')->latest()->get();
            $no = 1;

            foreach ($bookings as $booking) {
                $statusLabel = match ($booking->status) {
                    'approved' => 'Disetujui',
                    'rejected' => 'Ditolak',
                    default => 'Pending',
                };

                fputcsv($file, [
                    $no++,
                    '#'.$booking->id,
                    $booking->created_at->format('d/m/Y H:i'),
                    $booking->name,
                    $booking->email,
                    $booking->phone,
                    $booking->apartment?->name ?? '-',
                    $booking->apartment?->type ?? '-',
                    $booking->apartment ? number_format($booking->apartment->price, 0, ',', '.') : '-',
                    $booking->rental_duration ?? '1 Bulan',
                    $statusLabel,
                    $booking->message ?? '-',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function show(Booking $booking): View
    {
        $booking->load('apartment');

        return view('admin.bookings.show', compact('booking'));
    }

    public function update(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected'],
        ]);

        $oldStatus = $booking->status;
        $newStatus = $validated['status'];

        $booking->update($validated);

        // (1) Otomatis ubah status apartemen berdasarkan status pemesanan
        if ($booking->apartment) {
            if ($newStatus === 'approved' && $oldStatus !== 'approved') {
                // Pemesanan disetujui → apartemen menjadi 'disewa'
                $booking->apartment->update(['status' => 'rented']);
            } elseif ($newStatus === 'rejected' && $oldStatus === 'approved') {
                // Pemesanan ditolak (setelah sebelumnya disetujui) → apartemen kembali 'tersedia'
                $booking->apartment->update(['status' => 'available']);
            } elseif ($newStatus === 'pending' && $oldStatus === 'approved') {
                // Dikembalikan ke pending dari approved → apartemen kembali 'tersedia'
                $booking->apartment->update(['status' => 'available']);
            }
        }

        return back()->with('success', 'Status pemesanan berhasil diperbarui!');
    }

    public function destroy(Booking $booking): RedirectResponse
    {
        $booking->delete();

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Pemesanan berhasil dihapus!');
    }
}
