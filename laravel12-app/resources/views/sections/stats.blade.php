{{-- resources/views/sections/stats.blade.php --}}
<div class="stats-strip">
    @foreach ([
        ['number' => '50K+',   'label' => 'Talenta Terdaftar'],
        ['number' => '2.800+', 'label' => 'Perusahaan Partner'],
        ['number' => '92%',    'label' => 'Tingkat Penempatan'],
        ['number' => '4.8★',   'label' => 'Rating Pengguna'],
    ] as $stat)
    <div class="stat-item gsap-stat">
        <span class="stat-number">{{ $stat['number'] }}</span>
        <div class="stat-label">{{ $stat['label'] }}</div>
    </div>
    @endforeach
</div>

<style>
.stats-strip {
    background: var(--green-deep);
    padding: 3.5rem 5%;
    display: grid; grid-template-columns: repeat(4,1fr);
    gap: 2rem; max-width: 100%;
    position: relative; overflow: hidden;
}
.stats-strip::before {
    content: '';
    position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(255,255,255,.03), transparent);
    pointer-events: none;
}
.stat-item { text-align: center; }
.stat-number {
    font-family: 'Instrument Serif', serif;
    font-size: clamp(2.2rem,4vw,3rem); display: block;
    color: var(--green-bright);
    line-height: 1;
}
.stat-label { font-size: .85rem; color: rgba(255,255,255,.6); margin-top: 6px; }
@media (max-width: 600px) {
    .stats-strip { grid-template-columns: repeat(2,1fr); }
}
</style>
