@extends('layout.app')

@section('content')
    <div class="about-container">
        <section class="about-hero">
            <div class="about-text">
                <h1>Halo, Saya <span style="color: var(--accent-orange);">Yoga Anton</span></h1>
                <p>
                    Seorang <strong>Full-Stack Developer</strong> Saya memiliki *passion* dalam membangun aplikasi web yang
                    tidak hanya berfungsi dengan baik, tapi juga memberikan pengalaman pengguna yang luar biasa.
                </p>
                <p>
                    Saya memulai perjalanan coding saya sejak 2019-2021, bermula dari sebuah team kecil yang kami bangun
                    dikampus dan akhirnya benar-benar mengerjakan project kecil seperti Tugas Skripsi teman dan lainya, rasa
                    penasaran membawa kami untuk terus mengembangkan diri namun tidak benar-benar menekuninya, karena 1 dan
                    lain hal. Untuk saat ini saya saya sedang mendalami PHP dengan Laravel sebagai framework dan Tailwind
                    CSS menjadi tantangan baru untuk saya untuk terus berkembang.
                </p>
            </div>
        </section>
            <section class="skills-section">
                <h2 style="margin-bottom: 0.5rem;">Apa yang Saya Lakukan?</h2>
                <p style="color: var(--text-muted);">Berikut adalah beberapa materi belajar yang saat ini saya dalami untuk
                    mengasah kemampuan dan menunjang pekerjaan saya</p>

                <div class="skills-grid">
                    <div class="skill-item">Belajar Backend (Laravel)</div>
                    <div class="skill-item">Belajar Frontend (Vue/React)</div>
                    <div class="skill-item">Belajar UI Design (Figma)</div>
                    <div class="skill-item">Belajar Mengelola Database (MySQL)</div>
                </div>
            </section>

            <section>
                <h2 style="margin-bottom: 2rem;">Perjalanan Karier</h2>
                <div class="timeline">
                    <div class="timeline-item">
                        <h4 style="margin:0;">Freelance Web Developer</h4>
                        <small style="color: var(--accent-orange);">2019 - 2021</small>
                        <p style="margin-top: 0.5rem; color: var(--text-muted);">Membantu berbagai klien membangun sistem
                            manajemen stok dan inventory gudang.</p>
                    </div>
                    <div class="timeline-item">
                        <h4 style="margin:0;">Junior IT Support @CUPK Kalimantan Barat</h4>
                        <small style="color: var(--accent-orange);">2022 - 2023</small>
                        <p style="margin-top: 0.5rem; color: var(--text-muted);">Mengelola infrastruktur jaringan internal
                            dan membantu troubleshooting perangkat lunak.</p>
                    </div>
                    <div class="timeline-item">
                        <h4 style="margin:0;">Staff Perkebunan Kelapa Sawit PT.Sampoerna</h4>
                        <small style="color: var(--accent-orange);">2022 - 2023</small>
                        <p style="margin-top: 0.5rem; color: var(--text-muted);">Mengelola Hasil panen setiap harinya.</p>
                    </div>
                </div>
            </section>

            <div style="text-align: center; margin-top: 4rem; padding: 2rem; border-top: 1px solid #eee;">
                <h3>Tertarik bekerja sama ?</h3>
                <p>Saya selalu terbuka untuk proyek baru atau sekadar diskusi kopi virtual.</p>
                <a href="updatefiture@gmail.com" class="btn-cv" style="display: inline-block; margin-top: 1rem;">Kirim
                    Email</a>
            </div>
    </div>
@endsection
