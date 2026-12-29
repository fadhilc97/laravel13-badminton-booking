<div style="grid-column:1 / -1;display:flex;flex-wrap:wrap;gap:16px">
    <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:20px 24px;flex:1 1 220px">
        <div style="color:#4b5563;font-size:14px">Pesanan hari ini</div>
        <div style="font-size:30px;font-weight:700;margin-top:6px">{{ $orderCount }}</div>
        <div style="color:#4b5563;font-size:13px;margin-top:4px">Di {{ $courtCount }} lapangan</div>
    </div>
    <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:20px 24px;flex:1 1 220px">
        <div style="color:#4b5563;font-size:14px">Belum bayar</div>
        <div style="font-size:30px;font-weight:700;margin-top:6px">{{ $unpaidCount }}</div>
        <div style="color:#4b5563;font-size:13px;margin-top:4px">Perlu ditagih</div>
    </div>
    <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:20px 24px;flex:1 1 220px">
        <div style="color:#4b5563;font-size:14px">Total pendapatan hari ini</div>
        <div style="font-size:30px;font-weight:700;margin-top:6px">{{ $paidTotal }}</div>
        <div style="color:#4b5563;font-size:13px;margin-top:4px">Dari pesanan yang sudah dibayar</div>
    </div>
</div>
