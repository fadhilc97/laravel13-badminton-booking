<x-filament-panels::page>
    <div style="background: #f9fafb; padding: 24px; border-radius: 12px; color: #111827; font-size: 14px;">
        <div style="display: flex; flex-direction: column; gap: 16px; max-width: 1280px; margin: 0 auto;">
            <div style="display: flex; flex-wrap: wrap; gap: 12px; justify-content: space-between; align-items: center;">
                <div>
                    <h1 style="margin: 0; font-size: 24px; font-weight: 700;">Jadwal Pesanan</h1>
                    <div style="color: #4b5563; margin-top: 4px;">
                        {{ $dayName }} · {{ $orderCount }} pesanan, {{ $unpaidCount }} belum bayar
                    </div>
                </div>

                <x-filament::button type="button">
                    Buat Pesanan
                </x-filament::button>
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center;">
                <a
                    href="{{ $scheduleUrl }}?date={{ $prevDate }}"
                    aria-label="Hari sebelumnya"
                    style="display: flex; align-items: center; justify-content: center; width: 44px; height: 44px; box-sizing: border-box; border: 1px solid #d1d5db; border-radius: 8px; background: #ffffff; color: #111827; font-size: 20px; text-decoration: none;"
                >‹</a>

                <input
                    type="date"
                    aria-label="Pilih tanggal"
                    value="{{ $isoDate }}"
                    onchange="window.location.href = '{{ $scheduleUrl }}?date=' + encodeURIComponent(this.value)"
                    style="height: 44px; box-sizing: border-box; padding: 0 12px; border: 1px solid #d1d5db; border-radius: 8px; background: #ffffff; color: #111827; font-family: inherit; font-size: 14px; font-weight: 600;"
                >

                <a
                    href="{{ $scheduleUrl }}?date={{ $nextDate }}"
                    aria-label="Hari berikutnya"
                    style="display: flex; align-items: center; justify-content: center; width: 44px; height: 44px; box-sizing: border-box; border: 1px solid #d1d5db; border-radius: 8px; background: #ffffff; color: #111827; font-size: 20px; text-decoration: none;"
                >›</a>

                <a
                    href="{{ $scheduleUrl }}?date={{ $today }}"
                    style="display: flex; align-items: center; height: 44px; box-sizing: border-box; padding: 0 16px; border: 1px solid #d1d5db; border-radius: 8px; background: #ffffff; color: #111827; font-family: inherit; font-size: 14px; font-weight: 500; text-decoration: none;"
                >
                    Hari ini
                </a>

                <div style="margin-left: auto; display: flex; flex-wrap: wrap; gap: 16px;">
                    <span style="padding: 4px 10px; border-radius: 6px; background: #1d4ed8; color: #ffffff;">Sudah Bayar</span>
                    <span style="padding: 4px 10px; border-radius: 6px; background: #fed7aa; color: #7c2d12; border: 1px solid #c2410c;">Belum Bayar</span>
                    <span style="padding: 4px 10px; border-radius: 6px; background: #ffffff; border: 1px solid #d1d5db;">Kosong</span>
                    <span style="padding: 4px 10px; border-radius: 6px; background: #d1d5db; border: 1px solid #9ca3af;">Tutup</span>
                </div>
            </div>

            @if ($courts->isEmpty())
                <div style="display: flex; align-items: center; justify-content: center; padding: 32px; border: 1px solid #e5e7eb; border-radius: 12px; background: #ffffff; color: #4b5563;">
                    Belum ada lapangan aktif.
                </div>
            @else
                <div style="overflow-x: auto; background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px;">
                    <div
                        style="{{ $gridWidth ? 'width: '.$gridWidth.'; ' : '' }}min-width: {{ $gridMinWidth }}px; display: grid; grid-template-columns: 72px repeat({{ $columnCount }}, minmax(0, 1fr)); grid-template-rows: 48px repeat(24, 44px);"
                    >
                        <div
                            style="grid-column: 1; grid-row: 1; position: sticky; left: 0; z-index: 2; display: flex; align-items: center; justify-content: center; font-weight: 700; background: #f3f4f6; border-bottom: 2px solid #d1d5db; border-right: 1px solid #d1d5db;"
                        >
                            Jam
                        </div>

                        @foreach ($courts as $court)
                            <div
                                style="grid-column: {{ $loop->iteration + 1 }}; grid-row: 1; display: flex; align-items: center; justify-content: center; font-weight: 700; background: #f3f4f6; border-bottom: 2px solid #d1d5db;"
                            >
                                {{ $court->name }}
                            </div>
                        @endforeach

                        @foreach ($hours as $hour)
                            <div
                                style="grid-column: 1; grid-row: {{ $hour + 2 }}; position: sticky; left: 0; z-index: 1; display: flex; align-items: center; justify-content: center; font-weight: 600; color: #374151; background: #ffffff; border-bottom: 1px solid #e5e7eb; border-right: 1px solid #d1d5db;"
                            >
                                {{ str_pad((string) $hour, 2, '0', STR_PAD_LEFT) }}.00
                            </div>

                            @foreach ($courts as $court)
                                @php
                                    $isClosed = $hour < $startsAt || $hour >= $endsAt;
                                @endphp

                                <div
                                    style="grid-column: {{ $loop->iteration + 1 }}; grid-row: {{ $hour + 2 }}; background: {{ $isClosed ? '#d1d5db' : '#ffffff' }}; border-left: 1px solid #d1d5db; border-bottom: 1px solid #d1d5db;"
                                    title="{{ $isClosed ? 'Di luar jam operasional' : '' }}"
                                    aria-disabled="{{ $isClosed ? 'true' : 'false' }}"
                                ></div>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-filament-panels::page>
