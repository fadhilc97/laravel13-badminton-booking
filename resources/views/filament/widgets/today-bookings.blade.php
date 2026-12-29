<section style="grid-column:1 / -1;background:#fff;border:1px solid #e5e7eb;border-radius:12px;overflow:hidden">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;padding:16px 20px">
        <h2 style="margin:0;font-size:16px">Daftar pesanan hari ini</h2>
        <x-filament::link :href="$scheduleUrl" style="font-size:14px;font-weight:600">Lihat jadwal lapangan</x-filament::link>
    </div>

    <div style="overflow-x:auto">
        <table style="width:100%;border-collapse:collapse;font-size:14px">
            <thead style="background:#f9fafb">
                <tr>
                    <th style="padding:12px 20px;text-align:left;font-weight:600">Jam</th>
                    <th style="padding:12px 20px;text-align:left;font-weight:600">Lapangan</th>
                    <th style="padding:12px 20px;text-align:left;font-weight:600">Pemesan</th>
                    <th style="padding:12px 20px;text-align:left;font-weight:600">Telepon</th>
                    <th style="padding:12px 20px;text-align:left;font-weight:600">Total</th>
                    <th style="padding:12px 20px;text-align:left;font-weight:600">Status</th>
                    <th style="padding:12px 20px;text-align:left;font-weight:600">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td style="padding:14px 20px;border-top:1px solid #e5e7eb;white-space:nowrap">{{ $booking['time'] }}</td>
                        <td style="padding:14px 20px;border-top:1px solid #e5e7eb;white-space:nowrap">{{ $booking['courts'] }}</td>
                        <td style="padding:14px 20px;border-top:1px solid #e5e7eb;white-space:nowrap">{{ $booking['customer_name'] }}</td>
                        <td style="padding:14px 20px;border-top:1px solid #e5e7eb;white-space:nowrap">{{ $booking['customer_contact'] }}</td>
                        <td style="padding:14px 20px;border-top:1px solid #e5e7eb;white-space:nowrap">{{ $booking['total'] }}</td>
                        <td style="padding:14px 20px;border-top:1px solid #e5e7eb;white-space:nowrap">
                            @if ($booking['is_paid'])
                                <span style="background:#dcfce7;color:#166534;padding:4px 10px;border-radius:6px;font-size:12px;font-weight:600">Sudah Bayar</span>
                            @else
                                <span style="background:#fef3c7;color:#92400e;padding:4px 10px;border-radius:6px;font-size:12px;font-weight:600">Belum Bayar</span>
                            @endif
                        </td>
                        <td style="padding:14px 20px;border-top:1px solid #e5e7eb;white-space:nowrap">
                            @if (! $booking['is_paid'])
                                <button
                                    type="button"
                                    wire:click="markAsPaid({{ $booking['id'] }})"
                                    wire:loading.attr="disabled"
                                    style="min-height:44px;padding:0 12px;border:0;background:none;color:#15803d;font:600 14px Inter,sans-serif;cursor:pointer"
                                >Tandai Sudah Bayar</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding:24px 20px;border-top:1px solid #e5e7eb;text-align:center;color:#4b5563">Belum ada pesanan hari ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
