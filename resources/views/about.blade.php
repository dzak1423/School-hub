@extends('layouts.app')
@section('title', 'About School')

@section('content')
<section class="page-head">
    <div class="container">
        <span class="eyebrow">About School</span>
        <h1>Tentang SMK Informatika Pesat</h1>
        <p>Sekolah kejuruan yang menyiapkan lulusan kompeten, kreatif, dan siap menghadapi dunia kerja maupun pendidikan tinggi.</p>
    </div>
</section>

<section class="section">
    <div class="container split">
        <div class="frame"><img src="{{ asset('images/seed/about.svg') }}" alt="Ilustrasi gedung sekolah"></div>
        <div>
            <span class="eyebrow">Sejarah</span>
            <h2>Tumbuh bersama teknologi</h2>
            <p class="muted">SMK Informatika Pesat berkomitmen menghasilkan lulusan berkualitas dengan dukungan tenaga pendidik profesional, fasilitas modern, dan kerja sama industri.</p>
            <p class="muted">Kami percaya pendidikan adalah investasi terbaik untuk membangun masa depan yang lebih baik.</p>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="container">
        <div class="section-head"><div><span class="eyebrow">Visi dan Misi</span><h2>Arah yang kami tuju</h2></div></div>
        <div class="vm">
            <div class="box">
                <h3><i class="fa-solid fa-eye" style="color:var(--amber)"></i>&nbsp; Visi</h3>
                <p class="muted">Menjadi sekolah unggulan yang menghasilkan lulusan berkarakter, kompeten, inovatif, dan mampu bersaing di tingkat nasional maupun internasional.</p>
            </div>
            <div class="box">
                <h3><i class="fa-solid fa-bullseye" style="color:var(--cyan)"></i>&nbsp; Misi</h3>
                <ul>
                    <li>Menyelenggarakan pendidikan yang berkualitas.</li>
                    <li>Meningkatkan kompetensi peserta didik.</li>
                    <li>Mengembangkan karakter disiplin dan tanggung jawab.</li>
                    <li>Menjalin kerja sama dengan dunia industri.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="container">
        <div class="section-head"><div><span class="eyebrow">Nilai Sekolah</span><h2>Mengapa memilih kami</h2></div></div>
        <div class="values">
            <div class="value"><i class="fa-solid fa-user-graduate"></i><h3>Guru profesional</h3><p class="muted">Pengajar berpengalaman yang membimbing setiap siswa.</p></div>
            <div class="value"><i class="fa-solid fa-computer"></i><h3>Lab modern</h3><p class="muted">Laboratorium lengkap untuk praktik langsung.</p></div>
            <div class="value"><i class="fa-solid fa-trophy"></i><h3>Berprestasi</h3><p class="muted">Siswa aktif meraih juara di berbagai lomba.</p></div>
            <div class="value"><i class="fa-solid fa-handshake"></i><h3>Mitra industri</h3><p class="muted">Kerja sama dunia usaha untuk mendukung karier.</p></div>
        </div>
    </div>
</section>
@endsection
