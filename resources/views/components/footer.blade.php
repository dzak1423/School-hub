<footer class="footer">
    <div class="container">
        <div class="cols">
            <div>
                <a href="{{ route('home') }}" class="brand"><span class="brand-mark">S</span> SchoolHub</a>
                <p class="muted" style="margin-top:1rem;max-width:40ch">
                    Informasi Sekolah dalam Satu Platform. Website resmi SMK Informatika Pesat untuk program keahlian, guru, fasilitas, kegiatan, dan artikel.
                </p>
            </div>
            <div>
                <h4>Menu</h4>
                <ul>
                    <li><a href="{{ route('about') }}">About School</a></li>
                    <li><a href="{{ route('programs.index') }}">Programs</a></li>
                    <li><a href="{{ route('teachers.index') }}">Teachers</a></li>
                    <li><a href="{{ route('facilities.index') }}">Facilities</a></li>
                    <li><a href="{{ route('blog.index') }}">Blog</a></li>
                </ul>
            </div>
            <div>
                <h4>Kontak</h4>
                <ul>
                    <li><i class="fa-solid fa-location-dot"></i>&nbsp; Jl. Raya Tajur No. 126, Bogor</li>
                    <li><i class="fa-solid fa-phone"></i>&nbsp; (0251) 123456</li>
                    <li><i class="fa-solid fa-envelope"></i>&nbsp; info@schoolhub.sch.id</li>
                    <li style="margin-top:1rem"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-gauge"></i>&nbsp; Management Area</a></li>
                </ul>
            </div>
        </div>
        <div class="copy">
            <span>&copy; {{ date('Y') }} SMK Informatika Pesat. All rights reserved.</span>
            <span>Dibuat dengan Laravel, MVC, dan Blade</span>
        </div>
    </div>
</footer>
