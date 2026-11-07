/**
 * PresPor - Core Application Logic & Reactive State Store
 * Adheres strictly to the MySQL schema contract (prespor.db)
 * No em dash characters allowed in user-facing texts
 */

(function () {
    'use strict';

    const STORAGE_KEY = 'PRESPOR_DATABASE_V1';
    const SESSION_KEY = 'PRESPOR_CURRENT_SESSION';

    // Initial Seed Data mirroring exact MySQL schema
    const INITIAL_SEED = {
        users: [
            {
                id_user: 1,
                nisn: '0067823411',
                nama: 'Ahmad Fauzan',
                kelas: 'XII PPLG 1',
                alamat: 'Jl. Merdeka No. 45, Bandung',
                gmail: 'fauzan.siswa@gmail.com',
                pas_foto: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=240&h=240&fit=crop&crop=faces',
                password: 'password123',
                role: 'user'
            },
            {
                id_user: 2,
                nisn: '0071928422',
                nama: 'Siti Rahmawati',
                kelas: 'XI DKV 2',
                alamat: 'Jl. Surya Kencana No. 12, Bogor',
                gmail: 'siti.rahma@gmail.com',
                pas_foto: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?w=240&h=240&fit=crop&crop=faces',
                password: 'password123',
                role: 'user'
            },
            {
                id_user: 3,
                nisn: '0054391209',
                nama: 'Budi Santoso',
                kelas: 'XII TJKT 1',
                alamat: 'Jl. Diponegoro No. 8, Cimahi',
                gmail: 'budi.santoso@gmail.com',
                pas_foto: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=240&h=240&fit=crop&crop=faces',
                password: 'password123',
                role: 'user'
            },
            {
                id_user: 4,
                nisn: '0089123456',
                nama: 'Dewi Lestari',
                kelas: 'X AKL 1',
                alamat: 'Jl. Asia Afrika No. 102, Bandung',
                gmail: 'dewi.lestari@gmail.com',
                pas_foto: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=240&h=240&fit=crop&crop=faces',
                password: 'password123',
                role: 'user'
            },
            {
                id_user: 99,
                nisn: 'ADMIN001',
                nama: 'Drs. Hendro Wibowo, M.Pd',
                kelas: 'Pengelola Kesiswaan',
                alamat: 'Kantor Pengelola Kesiswaan',
                gmail: 'admin@prespor.sch.id',
                pas_foto: 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=240&h=240&fit=crop&crop=faces',
                password: 'admin',
                role: 'admin'
            }
        ],
        prestasi: [
            {
                id_prestasi: 1,
                nisn: '0067823411',
                nama: 'Ahmad Fauzan',
                kelas: 'XII PPLG 1',
                tanggal: '28 Okt 2024',
                pas_foto: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=240&h=240&fit=crop&crop=faces',
                prestasi: 'Juara 1 LKS Tingkat Provinsi Bidang Web Technologies 2024',
                bidang_prestasi: 'Teknologi/IT',
                bukti_prestasi: 'https://images.unsplash.com/photo-1579548122080-c35fd6820ecb?w=900&fit=crop',
                status: 'validated'
            },
            {
                id_prestasi: 2,
                nisn: '0071928422',
                nama: 'Siti Rahmawati',
                kelas: 'XI DKV 2',
                tanggal: '15 Sep 2024',
                pas_foto: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?w=240&h=240&fit=crop&crop=faces',
                prestasi: 'Medali Emas FLS2N Bidang Desain Poster Edukasi Nasional 2024',
                bidang_prestasi: 'Seni',
                bukti_prestasi: 'https://images.unsplash.com/photo-1607344645866-009c320c5ab8?w=900&fit=crop',
                status: 'validated'
            },
            {
                id_prestasi: 3,
                nisn: '0054391209',
                nama: 'Budi Santoso',
                kelas: 'XII TJKT 1',
                tanggal: '12 Agu 2024',
                pas_foto: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=240&h=240&fit=crop&crop=faces',
                prestasi: 'Juara 2 Kompetisi Jaringan Cisco NetAcad Regional Jawa Barat',
                bidang_prestasi: 'Teknologi/IT',
                bukti_prestasi: 'https://images.unsplash.com/photo-1557804506-669a67965ba0?w=900&fit=crop',
                status: 'validated'
            },
            {
                id_prestasi: 4,
                nisn: '0089123456',
                nama: 'Dewi Lestari',
                kelas: 'X AKL 1',
                tanggal: '20 Jul 2024',
                pas_foto: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=240&h=240&fit=crop&crop=faces',
                prestasi: 'Juara Harapan 1 Olimpiade Akuntansi Tingkat Pelajar Nasional',
                bidang_prestasi: 'Akademik',
                bukti_prestasi: 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=900&fit=crop',
                status: 'validated'
            },
            {
                id_prestasi: 5,
                nisn: '0067823411',
                nama: 'Ahmad Fauzan',
                kelas: 'XII PPLG 1',
                tanggal: '10 Jun 2024',
                pas_foto: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=240&h=240&fit=crop&crop=faces',
                prestasi: 'Finalis Hackathon Nasional Bidang EduTech Inovatif 2024',
                bidang_prestasi: 'Teknologi/IT',
                bukti_prestasi: 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=900&fit=crop',
                status: 'pending'
            },
            {
                id_prestasi: 6,
                nisn: '0071928422',
                nama: 'Siti Rahmawati',
                kelas: 'XI DKV 2',
                tanggal: '18 Mei 2024',
                pas_foto: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?w=240&h=240&fit=crop&crop=faces',
                prestasi: 'Juara 1 Lomba Ilustrasi Karakter Maskot Edukasi Jawa Barat 2024',
                bidang_prestasi: 'Seni',
                bukti_prestasi: 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=900&fit=crop',
                status: 'validated'
            },
            {
                id_prestasi: 7,
                nisn: '0054391209',
                nama: 'Budi Santoso',
                kelas: 'XII TJKT 1',
                tanggal: '05 Apr 2024',
                pas_foto: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=240&h=240&fit=crop&crop=faces',
                prestasi: 'Juara 3 Cyber Security CTF Competition Tingkat Siswa Nasional',
                bidang_prestasi: 'Teknologi/IT',
                bukti_prestasi: 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=900&fit=crop',
                status: 'validated'
            }
        ],
        portofolio: [
            {
                id_portofolio: 1,
                nisn: '0067823411',
                nama: 'Ahmad Fauzan',
                kelas: 'XII PPLG 1',
                pas_foto: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=240&h=240&fit=crop&crop=faces',
                portofolio: 'PresPor: Sistem Portal Portofolio & Prestasi Siswa Terpadu Berbasis Web',
                kategori: 'Teknologi & Aplikasi',
                tipe_bukti: 'link',
                bukti_portofolio: 'https://github.com/smkn1/prespor-app',
                thumbnail: 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&auto=format&fit=crop&q=80',
                deskripsi: 'Platform web responsif untuk pencatatan, kurasi, dan publikasi portofolio siswa kejuruan dengan verifikasi NISN.',
                tanggal: '25 Okt 2024'
            },
            {
                id_portofolio: 2,
                nisn: '0071928422',
                nama: 'Siti Rahmawati',
                kelas: 'XI DKV 2',
                pas_foto: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?w=240&h=240&fit=crop&crop=faces',
                portofolio: 'Identitas Visual & Maskot Resmi Pameran Seni Pelajar Jawa Barat 2024',
                kategori: 'Desain Grafis & Multimedia',
                tipe_bukti: 'img',
                bukti_portofolio: 'https://images.unsplash.com/photo-1626785774573-4b799315345d?w=900&fit=crop',
                thumbnail: 'https://images.unsplash.com/photo-1626785774573-4b799315345d?w=800&auto=format&fit=crop&q=80',
                deskripsi: 'Panduan identitas merek komprehensif: logo korporat, tipografi, desain merchandise, dan maskot vektor 3D bertema edukasi.',
                tanggal: '18 Okt 2024'
            },
            {
                id_portofolio: 3,
                nisn: '0054391209',
                nama: 'Budi Santoso',
                kelas: 'XII TJKT 1',
                pas_foto: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=240&h=240&fit=crop&crop=faces',
                portofolio: 'Perancangan Topologi Jaringan Fiber Optic Kampus Sekolah 3 Gedung',
                kategori: 'Jaringan & Keamanan Sistem',
                tipe_bukti: 'screenshot',
                bukti_portofolio: 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?w=900&fit=crop',
                thumbnail: 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?w=800&auto=format&fit=crop&q=80',
                deskripsi: 'Blueprint topologi jaringan terintegrasi mencakup konfigurasi VLAN, MikroTik routing core, dan link failover otomatis 10 Gbps.',
                tanggal: '12 Okt 2024'
            },
            {
                id_portofolio: 4,
                nisn: '0089123456',
                nama: 'Dewi Lestari',
                kelas: 'X AKL 1',
                pas_foto: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=240&h=240&fit=crop&crop=faces',
                portofolio: 'Kertas Kerja & Laporan Audit Keuangan Koperasi Siswa Terverifikasi 2024',
                kategori: 'Bisnis & Keuangan',
                tipe_bukti: 'text',
                bukti_portofolio: 'Penyusunan laporan neraca lajur komprehensif, jurnal penyesuaian akhir periode, rekonsiliasi kas bank harian, dan analisis rasio rentabilitas unit usaha koperasi sekolah.',
                thumbnail: 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?w=800&auto=format&fit=crop&q=80',
                deskripsi: 'Audit pembukuan berkala dan penyusunan neraca lajur keuangan koperasi siswa berbasis standar akuntansi digital.',
                tanggal: '05 Okt 2024'
            },
            {
                id_portofolio: 5,
                nisn: '0067823411',
                nama: 'Ahmad Fauzan',
                kelas: 'XII PPLG 1',
                pas_foto: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=240&h=240&fit=crop&crop=faces',
                portofolio: 'Smart Attendance: Presensi Realtime Siswa Berbasis Geofencing GPS & QR Code',
                kategori: 'Teknologi & Aplikasi',
                tipe_bukti: 'link',
                bukti_portofolio: 'https://github.com/smkn1/smart-attendance',
                thumbnail: 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=800&auto=format&fit=crop&q=80',
                deskripsi: 'Sistem presensi mobile anti-titip absen dengan validasi radius lokasi GPS guru dan token QR terenkripsi yang berganti tiap 30 detik.',
                tanggal: '29 Sep 2024'
            },
            {
                id_portofolio: 6,
                nisn: '0071928422',
                nama: 'Siti Rahmawati',
                kelas: 'XI DKV 2',
                pas_foto: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?w=240&h=240&fit=crop&crop=faces',
                portofolio: 'Desain UI/UX Inklusif Mobile Learning App untuk Pelajar Disabilitas',
                kategori: 'Desain Grafis & Multimedia',
                tipe_bukti: 'img',
                bukti_portofolio: 'https://images.unsplash.com/photo-1581291518857-4e27b48ff24e?w=900&fit=crop',
                thumbnail: 'https://images.unsplash.com/photo-1581291518857-4e27b48ff24e?w=800&auto=format&fit=crop&q=80',
                deskripsi: 'Purwarupa UI mobile ramah aksesibilitas dengan dukungan kontras tinggi WCAG AAA, font dyslexic-friendly, dan tactile icon design.',
                tanggal: '20 Sep 2024'
            },
            {
                id_portofolio: 7,
                nisn: '0054391209',
                nama: 'Budi Santoso',
                kelas: 'XII TJKT 1',
                pas_foto: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=240&h=240&fit=crop&crop=faces',
                portofolio: 'Automated Network Alerting & Bandwidth Monitor via Telegram Bot',
                kategori: 'Jaringan & Keamanan Sistem',
                tipe_bukti: 'link',
                bukti_portofolio: 'https://github.com/smkn1/netmon-bot',
                thumbnail: 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=800&auto=format&fit=crop&q=80',
                deskripsi: 'Bot automasi monitoring router Mikrotik yang mengirimkan alert instan saat traffic internet overload atau server sekolah offline.',
                tanggal: '14 Sep 2024'
            },
            {
                id_portofolio: 8,
                nisn: '0089123456',
                nama: 'Dewi Lestari',
                kelas: 'X AKL 1',
                pas_foto: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=240&h=240&fit=crop&crop=faces',
                portofolio: 'Dashboard Visualisasi Proyeksi Arus Kas dan BEP Unit Produksi Siswa',
                kategori: 'Bisnis & Keuangan',
                tipe_bukti: 'screenshot',
                bukti_portofolio: 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=900&fit=crop',
                thumbnail: 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800&auto=format&fit=crop&q=80',
                deskripsi: 'Lembar kerja visual dan dashboard analisis titik impas (Break Even Point) serta simulasi laba kotor untuk produk kreatif kejuruan.',
                tanggal: '02 Sep 2024'
            }
        ],
        berita: [
            {
                id_berita: 1,
                judul: 'Siswa SMK Negeri 1 Meraih Juara 1 LKS Bidang Web Technologies',
                kategori: 'Prestasi Siswa',
                ringkasan: 'Perwakilan siswa kelas XII PPLG 1 berhasil mengharumkan nama sekolah dengan meraih podium tertinggi pada Lomba Kompetensi Siswa tingkat Provinsi Jawa Barat.',
                tanggal: '28 Oktober 2024',
                trending: true
            },
            {
                id_berita: 2,
                judul: 'Sosialisasi Verifikasi Berkas Portofolio dan Prestasi Semester Ganjil',
                kategori: 'Pengumuman Resmi',
                ringkasan: 'Biro Kesiswaan mengumumkan jadwal kurasi karya portofolio siswa seluruh kelas sebagai prasyarat transkrip rekam jejak kompetensi.',
                tanggal: '24 Oktober 2024',
                trending: true
            },
            {
                id_berita: 3,
                judul: 'Sekolah Menjalin Kemitraan Strategis Pengujian Portofolio dengan Industri Mitra',
                kategori: 'Kemitraan Industri',
                ringkasan: 'Tiga perusahaan mitra teknologi resmi menandatangani kerja sama validasi portofolio siswa kelas XII untuk jalur rekrutmen kerja cepat.',
                tanggal: '18 Oktober 2024',
                trending: false
            }
        ]
    };

    // State Store Helper
    const Store = {
        get() {
            try {
                const data = localStorage.getItem(STORAGE_KEY);
                if (!data) {
                    localStorage.setItem(STORAGE_KEY, JSON.stringify(INITIAL_SEED));
                    return INITIAL_SEED;
                }
                const parsed = JSON.parse(data);
                if (parsed && parsed.prestasi) {
                    let updated = false;

                    // Schema migration: remove obsolete 'jurusan' field & sync kelas as VARCHAR
                    if (parsed.users && parsed.users.some(u => u.jurusan !== undefined)) {
                        parsed.users.forEach(u => {
                            const seedU = INITIAL_SEED.users.find(su => su.nisn === u.nisn);
                            if (seedU) u.kelas = seedU.kelas;
                            else if (u.jurusan) u.kelas = `${u.kelas || ''} ${u.jurusan}`.trim();
                            delete u.jurusan;
                        });
                        updated = true;
                    }
                    if (parsed.prestasi && parsed.prestasi.some(p => p.jurusan !== undefined)) {
                        parsed.prestasi.forEach(p => {
                            const seedP = INITIAL_SEED.prestasi.find(sp => sp.id_prestasi === p.id_prestasi);
                            if (seedP) p.kelas = seedP.kelas;
                            else if (p.jurusan) p.kelas = `${p.kelas || ''} ${p.jurusan}`.trim();
                            delete p.jurusan;
                        });
                        updated = true;
                    }
                    if (parsed.portofolio && parsed.portofolio.some(po => po.jurusan !== undefined)) {
                        parsed.portofolio.forEach(po => {
                            const seedPo = INITIAL_SEED.portofolio.find(spo => spo.id_portofolio === po.id_portofolio);
                            if (seedPo) po.kelas = seedPo.kelas;
                            else if (po.jurusan) po.kelas = `${po.kelas || ''} ${po.jurusan}`.trim();
                            delete po.jurusan;
                        });
                        updated = true;
                    }

                    const defaultDates = ['28 Okt 2024', '15 Sep 2024', '12 Agu 2024', '20 Jul 2024', '10 Jun 2024', '18 Mei 2024', '05 Apr 2024'];
                    parsed.prestasi.forEach((p, idx) => {
                        if (!p.tanggal) {
                            p.tanggal = defaultDates[idx % defaultDates.length];
                            updated = true;
                        }
                    });
                    if (parsed.prestasi.length < INITIAL_SEED.prestasi.length) {
                        INITIAL_SEED.prestasi.forEach(seedItem => {
                            if (!parsed.prestasi.some(p => p.id_prestasi === seedItem.id_prestasi)) {
                                parsed.prestasi.push(seedItem);
                                updated = true;
                            }
                        });
                    }

                    // Upgrade or synchronize portofolio seed
                    if (!parsed.portofolio || parsed.portofolio.length < INITIAL_SEED.portofolio.length || !parsed.portofolio[0]?.thumbnail) {
                        parsed.portofolio = JSON.parse(JSON.stringify(INITIAL_SEED.portofolio));
                        updated = true;
                    }

                    if (updated) {
                        localStorage.setItem(STORAGE_KEY, JSON.stringify(parsed));
                    }
                }
                return parsed;
            } catch (e) {
                console.error('Error reading localStorage:', e);
                return INITIAL_SEED;
            }
        },
        save(data) {
            try {
                localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
            } catch (e) {
                console.error('Error saving localStorage:', e);
            }
        },
        reset() {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(INITIAL_SEED));
        }
    };

    // Session Management Helper
    const Session = {
        get() {
            try {
                const session = localStorage.getItem(SESSION_KEY);
                if (!session) {
                    return { role: 'guest', user: null };
                }
                return JSON.parse(session);
            } catch (e) {
                return { role: 'guest', user: null };
            }
        },
        set(role, user = null) {
            const data = { role, user };
            localStorage.setItem(SESSION_KEY, JSON.stringify(data));
            return data;
        },
        clear() {
            localStorage.setItem(SESSION_KEY, JSON.stringify({ role: 'guest', user: null }));
        }
    };

    // Main PresPorApp Public Interface
    window.PresPorApp = {
        store: Store,
        session: Session,

        init() {
            this.ensureInitialized();
            this.renderNavbarSession();
            this.setupEscapeListener();

            // Run page-specific logic
            const page = document.body.dataset.page || document.querySelector('main')?.dataset.page || '';
            if (page === 'home' || document.getElementById('home-featured-prestasi')) this.renderHomePage();
            if (page === 'prestasi') this.renderPrestasiPage();
            if (page === 'portofolio') this.renderPortofolioPage();
            if (page === 'login') this.renderLoginPage();
            if (page === 'dashboard') this.renderDashboardPage();
            if (page === 'admin') this.renderAdminPage();
        },

        ensureInitialized() {
            const data = Store.get();
            if (!data || !data.users || data.users.length === 0) {
                Store.reset();
            }
        },

        getPath(path) {
            const p = window.location.pathname.replace(/\\/g, '/');
            const isSub = p.includes('/auth/') || p.includes('/siswa/') || p.includes('/admin/');
            return (isSub ? '../' : '') + path;
        },

        // Role Switcher Simulation
        switchRole(newRole) {
            const db = Store.get();
            if (newRole === 'admin') {
                const adminUser = db.users.find(u => u.role === 'admin') || db.users[4];
                Session.set('admin', adminUser);
                this.showToast('Beralih ke sesi: Administrator Sekolah', 'info');
            } else if (newRole === 'user') {
                const student = db.users.find(u => u.role === 'user') || db.users[0];
                Session.set('user', student);
                this.showToast('Beralih ke sesi: Siswa (' + student.nama + ')', 'info');
            } else {
                Session.clear();
                this.showToast('Beralih ke sesi: Tamu Publik (Guest)', 'info');
            }
            this.renderNavbarSession();

            // Re-render current page if applicable
            const page = document.body.dataset.page || document.querySelector('main')?.dataset.page || '';
            if (page === 'dashboard') {
                if (newRole !== 'user') {
                    window.location.href = this.getPath('auth/login.html');
                    return;
                }
                this.renderDashboardPage();
            } else if (page === 'admin') {
                if (newRole !== 'admin') {
                    window.location.href = this.getPath('auth/login.html');
                    return;
                }
                this.renderAdminPage();
            } else if (page === 'home' || document.getElementById('home-featured-prestasi')) {
                this.renderHomePage();
            } else if (page === 'prestasi') {
                this.renderPrestasiPage();
            } else if (page === 'portofolio') {
                this.renderPortofolioPage();
            }
        },

        // Update Navbar elements dynamically based on Session
        renderNavbarSession() {
            if (document.body.dataset.backend === 'true') return;
            const sess = Session.get();
            const navRoleLinks = document.getElementById('nav-role-links');
            const mobileRoleLinks = document.getElementById('mobile-role-links');
            const navAuth = document.getElementById('nav-auth-container');
            const mobileAuth = document.getElementById('mobile-auth-container');

            // Highlight active role pill in navbar switcher
            ['guest', 'user', 'admin'].forEach(r => {
                const btn = document.getElementById('role-btn-' + r);
                if (btn) {
                    if (sess.role === r) {
                        btn.className = 'role-switch-btn px-2.5 py-1 rounded-full font-bold bg-slate-900 text-white shadow-xs';
                    } else {
                        btn.className = 'role-switch-btn px-2.5 py-1 rounded-full font-bold text-slate-500 hover:text-slate-900 transition';
                    }
                }
            });

            // Update Desktop Nav Links (Dashboard Siswa hidden from navbar links as requested)
            if (navRoleLinks) {
                let roleHtml = '';
                if (sess.role === 'admin') {
                    roleHtml += `<a href="${this.getPath('admin/dashboard.html')}" class="px-3.5 py-2 rounded-full font-bold text-blue-900 bg-blue-100 border border-blue-200 transition">Panel Admin</a>`;
                }
                navRoleLinks.innerHTML = roleHtml;
            }

            // Update Mobile Nav Links
            if (mobileRoleLinks) {
                let mRoleHtml = '';
                if (sess.role === 'admin') {
                    mRoleHtml += `<a href="${this.getPath('admin/dashboard.html')}" class="block px-3.5 py-2.5 rounded-xl font-bold text-blue-900 bg-blue-100">Panel Admin</a>`;
                }
                mobileRoleLinks.innerHTML = mRoleHtml;
            }

            // Update Auth Button / Clickable User Profile
            if (navAuth) {
                if (sess.role === 'guest' || !sess.user) {
                    navAuth.innerHTML = `
                        <a href="${this.getPath('auth/login.html')}" class="btn-tactile btn-tactile-dark px-4 py-2 text-xs">
                            Masuk
                        </a>
                    `;
                } else {
                    const u = sess.user;
                    const destination = u.role === 'admin' ? this.getPath('admin/dashboard.html') : this.getPath('siswa/dashboard.html');
                    navAuth.innerHTML = `
                        <div class="flex items-center gap-2">
                            <a href="${destination}" class="flex items-center gap-2.5 px-3 py-1.5 rounded-full bg-slate-100 hover:bg-slate-200 border-2 border-slate-200 transition group" title="Buka Profil & Dashboard">
                                <img src="${u.pas_foto}" alt="${u.nama}" class="w-7 h-7 rounded-full object-cover border border-slate-300">
                                <div class="text-left text-xs pr-1">
                                    <div class="font-extrabold text-slate-900 leading-tight group-hover:text-blue-900 transition">${u.nama}</div>
                                    <div class="text-[10px] text-slate-500 font-mono">${u.role === 'admin' ? 'Admin' : 'NISN: ' + u.nisn}</div>
                                </div>
                            </a>
                            <button type="button" onclick="PresPorApp.logout()" class="p-1.5 text-slate-400 hover:text-rose-600 rounded-full hover:bg-rose-50 transition" title="Keluar">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            </button>
                        </div>
                    `;
                }
            }

            // Update Mobile Auth
            if (mobileAuth) {
                if (sess.role === 'guest' || !sess.user) {
                    mobileAuth.innerHTML = `
                        <a href="${this.getPath('auth/login.html')}" class="btn-tactile btn-tactile-dark block w-full py-2.5 text-center text-xs">
                            Masuk / Registrasi Akun
                        </a>
                    `;
                } else {
                    const u = sess.user;
                    const destination = u.role === 'admin' ? this.getPath('admin/dashboard.html') : this.getPath('siswa/dashboard.html');
                    mobileAuth.innerHTML = `
                        <div class="p-3 rounded-2xl bg-slate-50 border-2 border-slate-200 space-y-2">
                            <a href="${destination}" class="flex items-center justify-between group">
                                <div class="flex items-center gap-3">
                                    <img src="${u.pas_foto}" alt="${u.nama}" class="w-10 h-10 rounded-full object-cover border-2 border-slate-300">
                                    <div class="text-xs">
                                        <div class="font-extrabold text-slate-900 group-hover:text-blue-900 transition">${u.nama}</div>
                                        <div class="text-slate-500 font-mono">${u.role === 'admin' ? 'Admin' : 'NISN: ' + u.nisn}</div>
                                    </div>
                                </div>
                                <span class="text-xs font-bold text-blue-900 bg-blue-100 px-3 py-1 rounded-full group-hover:bg-blue-200 transition">Buka Profil &rarr;</span>
                            </a>
                            <button type="button" onclick="PresPorApp.logout()" class="w-full mt-2 py-1.5 text-xs font-bold text-rose-600 bg-rose-50 border border-rose-200 rounded-xl hover:bg-rose-100 transition text-center">
                                Keluar Akun
                            </button>
                        </div>
                    `;
                }
            }
        },

        toggleMobileMenu() {
            const drawer = document.getElementById('mobile-menu-drawer');
            if (drawer) {
                drawer.classList.toggle('hidden');
            }
        },

        // Universal Search by NISN
        searchNISNFromNavbar(isMobile = false) {
            const inputId = isMobile ? 'mobile-nisn-input' : 'global-nisn-input';
            const input = document.getElementById(inputId);
            if (!input || !input.value.trim()) {
                this.showToast('Silakan masukkan NISN atau nama siswa.', 'error');
                return;
            }
            this.searchNISN(input.value.trim());
        },

        searchNISN(query) {
            const db = Store.get();
            const normalizedQuery = query.toLowerCase().trim();
            const student = db.users.find(u => 
                (u.role === 'user') && (u.nisn.toLowerCase() === normalizedQuery || u.nama.toLowerCase().includes(normalizedQuery))
            );

            const modal = document.getElementById('modal-nisn');
            const modalBody = document.getElementById('modal-nisn-body');
            if (!modal || !modalBody) return;

            if (!student) {
                modalBody.innerHTML = `
                    <div class="py-12 text-center space-y-3">
                        <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 mx-auto flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <h4 class="text-base font-bold text-slate-800">Data Siswa Tidak Ditemukan</h4>
                        <p class="text-xs text-slate-500 max-w-sm mx-auto">
                            Tidak ditemukan siswa dengan kata kunci "<span class="font-mono text-slate-700">${escapeHtml(query)}</span>". Pastikan nomor NISN 10-digit terdaftar resmi.
                        </p>
                    </div>
                `;
            } else {
                const sess = Session.get();
                const isPrivileged = sess && (sess.role === 'admin' || (sess.user && sess.user.nisn === student.nisn));
                const validatedPrestasi = db.prestasi.filter(p => p.nisn === student.nisn && p.status === 'validated');
                const portofolios = db.portofolio.filter(p => p.nisn === student.nisn);
                const handleSlug = student.nama.toLowerCase().replace(/\s+/g, '-');

                // Build Combined Featured Works Rows (Excel / GitHub Style)
                const featuredItems = [
                    ...validatedPrestasi.map(p => ({
                        title: p.prestasi,
                        category: `Prestasi (${p.bidang_prestasi})`,
                        date: p.tanggal || '2024',
                        btnText: 'Lihat Sertifikat',
                        btnAction: `PresPorApp.openEvidence('${escapeHtml(p.prestasi)}', 'img', '${p.bukti_prestasi}')`
                    })),
                    ...portofolios.map(p => ({
                        title: p.portofolio,
                        category: `Portofolio (${p.tipe_bukti.toUpperCase()})`,
                        date: 'Terbit',
                        btnText: 'Buka Karya',
                        btnAction: `PresPorApp.openEvidence('${escapeHtml(p.portofolio)}', '${escapeHtml(p.tipe_bukti)}', '${escapeHtml(p.bukti_portofolio)}')`
                    }))
                ];

                let featuredRowsHtml = '';
                if (featuredItems.length === 0) {
                    featuredRowsHtml = `
                        <tr>
                            <td colspan="3" class="py-4 text-center text-xs text-slate-500 italic">Belum ada catatan prestasi atau portofolio publik.</td>
                        </tr>
                    `;
                } else {
                    featuredRowsHtml = featuredItems.map(item => `
                        <tr>
                            <td class="font-bold text-slate-900">${escapeHtml(item.title)}</td>
                            <td class="text-slate-600 text-xs whitespace-nowrap">
                                <span class="font-mono text-[11px] font-semibold">${escapeHtml(item.category)}</span>
                            </td>
                            <td class="whitespace-nowrap text-right">
                                <button 
                                    type="button" 
                                    onclick="${item.btnAction}"
                                    class="btn-tactile btn-tactile-white px-3 py-1 text-xs font-bold"
                                >
                                    ${item.btnText}
                                </button>
                            </td>
                        </tr>
                    `).join('');
                }

                modalBody.innerHTML = `
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start text-left">
                        
                        <!-- Left Sidebar Column: Large Avatar, Info, Action Button -->
                        <div class="md:col-span-4 lg:col-span-4 space-y-4 text-center md:text-left">
                            <div class="relative inline-block w-40 h-40 sm:w-48 sm:h-48 mx-auto md:mx-0">
                                <img 
                                    src="${student.pas_foto}" 
                                    alt="${escapeHtml(student.nama)}" 
                                    class="w-full h-full rounded-full object-cover border-4 border-slate-300 shadow-sm"
                                >
                                <div class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-slate-900 border-2 border-white flex items-center justify-center text-sm shadow-sm" title="Status Akun Terdaftar">
                                    🎓
                                </div>
                            </div>

                            <div class="space-y-1">
                                <h3 class="text-xl font-black text-slate-900 leading-tight">${escapeHtml(student.nama)}</h3>
                                <div class="text-xs font-mono text-slate-500 font-bold">${isPrivileged ? `@${escapeHtml(student.nisn)}` : `@${handleSlug}`}</div>
                            </div>

                            <button 
                                type="button" 
                                class="btn-tactile btn-tactile-white w-full py-2 text-xs font-bold pointer-events-none"
                            >
                                Siswa Terdaftar Aktif
                            </button>

                            <div class="space-y-2 text-xs text-slate-600 font-medium pt-2 border-t border-slate-200">
                                <div class="flex items-center justify-center md:justify-start gap-2">
                                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                                    <span>Kelas ${escapeHtml(student.kelas)}</span>
                                </div>
                                <div class="flex items-center justify-center md:justify-start gap-2">
                                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                    <span class="truncate">${escapeHtml(student.gmail)}</span>
                                </div>
                                <div class="flex items-center justify-center md:justify-start gap-2">
                                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                    <span>${escapeHtml(student.alamat)}</span>
                                </div>
                                ${isPrivileged ? `
                                    <div class="flex items-center justify-center md:justify-start gap-2 font-mono">
                                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                                        <span>NISN: <strong class="text-slate-900">${escapeHtml(student.nisn)}</strong></span>
                                    </div>
                                ` : ''}
                            </div>
                        </div>

                        <!-- Right Main Column: README Profile Container -->
                        <div class="md:col-span-8 lg:col-span-8 space-y-4">
                            <div class="rounded-2xl border-2 border-slate-300 bg-white shadow-xs overflow-hidden">
                                <!-- Header Tab -->
                                <div class="bg-slate-100 px-4 py-2.5 border-b-2 border-slate-300 flex items-center justify-between font-mono text-xs text-slate-700">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full bg-slate-400 inline-block"></span>
                                        <span>${handleSlug} / README.md</span>
                                    </div>
                                    <span class="text-slate-500 text-[11px] font-bold">DIREKTORI RESMI</span>
                                </div>

                                <!-- README Content Body -->
                                <div class="p-5 sm:p-6 space-y-5">

                                    <!-- Heading & Summary -->
                                    <div class="space-y-1.5">
                                        <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-snug">
                                            @${escapeHtml(student.nama)}
                                        </h3>
                                        <p class="text-xs text-slate-600 leading-relaxed">
                                            Siswa aktif kelas ${escapeHtml(student.kelas)} SMK Negeri 1. Berfokus pada pengembangan portofolio mandiri dan keikutsertaan kompetisi kesiswaan.
                                        </p>
                                        <div class="pt-1 text-[11px] font-mono text-slate-500 font-bold uppercase tracking-wider">
                                            KELAS ${escapeHtml(student.kelas)} &bull; Portofolio Digital &bull; Prestasi Terverifikasi
                                        </div>
                                    </div>

                                    <!-- Featured Works Section -->
                                    <div class="pt-3 border-t border-slate-200 space-y-2.5">
                                        <div class="flex items-center justify-between">
                                            <h4 class="font-mono text-xs font-bold text-slate-900 uppercase tracking-wider">Featured Works (${featuredItems.length})</h4>
                                        </div>
                                        <div class="overflow-x-auto rounded-xl border border-slate-200">
                                            <table class="table-excel text-xs">
                                                <thead>
                                                    <tr>
                                                        <th>Prestasi / Portofolio</th>
                                                        <th>Kategori</th>
                                                        <th class="text-right">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    ${featuredRowsHtml}
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                `;
            }

            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        },

        closeNISNModal() {
            const modal = document.getElementById('modal-nisn');
            if (modal) {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        },

        // Universal Evidence Modal (Sertifikat / Karya)
        openEvidence(title, type, src) {
            const modal = document.getElementById('modal-evidence');
            const titleEl = document.getElementById('modal-evidence-title');
            const bodyEl = document.getElementById('modal-evidence-body');
            if (!modal || !titleEl || !bodyEl) return;

            titleEl.textContent = title;

            if (type === 'img' || type === 'screenshot') {
                bodyEl.innerHTML = `
                    <div class="space-y-3">
                        <img src="${src}" alt="${title}" class="w-full max-h-[60vh] object-contain rounded-lg border border-slate-200 bg-slate-900">
                        <div class="text-right">
                            <a href="${src}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-xs font-semibold text-blue-700 hover:underline">
                                Buka Ukuran Penuh (Resolusi Asli)
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        </div>
                    </div>
                `;
            } else if (type === 'link') {
                bodyEl.innerHTML = `
                    <div class="py-6 text-center space-y-4">
                        <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-700 mx-auto flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </div>
                        <div class="space-y-1">
                            <h4 class="text-sm font-bold text-slate-900">Tautan Repositori / Demo Eksternal</h4>
                            <p class="text-xs text-slate-500 font-mono break-all">${escapeHtml(src)}</p>
                        </div>
                        <a href="${src}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-white bg-blue-900 rounded-lg hover:bg-blue-800 transition">
                            Kunjungi Tautan Sekarang
                        </a>
                    </div>
                `;
            } else {
                // text type
                bodyEl.innerHTML = `
                    <div class="space-y-2">
                        <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Ringkasan Dokumen Teknis:</div>
                        <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-700 leading-relaxed font-mono whitespace-pre-wrap">
                            ${escapeHtml(src)}
                        </div>
                    </div>
                `;
            }

            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        },

        closeEvidenceModal() {
            const modal = document.getElementById('modal-evidence');
            if (modal) {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        },

        // Dedicated Rich Portfolio Detail Modal (Funimated Hardware Style)
        openPortfolioDetail(id) {
            const db = Store.get();
            const item = db.portofolio.find(p => p.id_portofolio == id);
            if (!item) {
                this.showToast('Data portofolio tidak ditemukan.', 'error');
                return;
            }

            const modal = document.getElementById('modal-portfolio-detail');
            const titleEl = document.getElementById('modal-porto-title');
            const bodyEl = document.getElementById('modal-porto-body');
            if (!modal || !bodyEl) return;

            if (titleEl) titleEl.textContent = 'Detail Karya Portofolio Siswa';

            const author = db.users.find(u => u.nisn === item.nisn) || {
                nama: item.nama,
                kelas: item.kelas,
                pas_foto: item.pas_foto || 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=240&h=240&fit=crop&crop=faces',
                nisn: item.nisn,
                alamat: 'Siswa SMK Negeri 1'
            };

            const getCategoryBadge = (kategori) => {
                const k = (kategori || '').toLowerCase();
                if (k.includes('teknologi') || k.includes('aplikasi')) return 'bg-[#E0F2FE] text-[#0369A1] border-[#7DD3FC]';
                if (k.includes('desain') || k.includes('multimedia')) return 'bg-[#FFE4EC] text-[#9D174D] border-[#FF8DA1]';
                if (k.includes('jaringan') || k.includes('keamanan') || k.includes('sistem')) return 'bg-[#DCFCE7] text-[#166534] border-[#86EFAC]';
                if (k.includes('keuangan') || k.includes('bisnis') || k.includes('akuntansi')) return 'bg-[#FFF275] text-[#1E293B] border-[#FDE047]';
                return 'bg-slate-100 text-slate-700 border-slate-300';
            };

            const formatBadge = item.tipe_bukti === 'link' ? 'Tautan Web / Repositori' : (item.tipe_bukti === 'img' ? 'Berkas Gambar' : (item.tipe_bukti === 'screenshot' ? 'Tangkapan Layar' : 'Dokumen Teks'));

            let previewMediaHtml = '';
            if (item.tipe_bukti === 'img' || item.tipe_bukti === 'screenshot') {
                const imgSrc = item.bukti_portofolio || item.thumbnail;
                previewMediaHtml = `
                    <div class="rounded-2xl border-2 border-slate-200 overflow-hidden bg-slate-900 group relative">
                        <img src="${imgSrc}" alt="${escapeHtml(item.portofolio)}" class="w-full max-h-[50vh] object-contain mx-auto">
                        <div class="p-3 bg-slate-900/90 flex items-center justify-between text-xs text-white">
                            <span class="font-mono text-[11px] text-slate-400">Pratinjau Artefak Visual</span>
                            <a href="${imgSrc}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-blue-300 hover:text-white font-bold transition">
                                <span>Buka Resolusi Penuh</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        </div>
                    </div>
                `;
            } else if (item.tipe_bukti === 'link') {
                previewMediaHtml = `
                    <div class="p-5 rounded-2xl border-2 border-slate-200 bg-slate-50 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-2xl bg-blue-100 border-2 border-blue-300 text-blue-900 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Tautan Repositori / Demo Eksternal</h4>
                                <p class="text-xs font-mono font-bold text-slate-900 break-all">${escapeHtml(item.bukti_portofolio)}</p>
                            </div>
                        </div>
                        <a href="${escapeHtml(item.bukti_portofolio)}" target="_blank" rel="noopener noreferrer" class="btn-tactile btn-tactile-dark px-4 py-2 text-xs shrink-0 whitespace-nowrap">
                            Kunjungi Repositori &rarr;
                        </a>
                    </div>
                `;
            } else {
                previewMediaHtml = `
                    <div class="space-y-2">
                        <div class="text-[11px] font-mono font-bold text-slate-400 uppercase tracking-wider">Ringkasan Laporan Teknis:</div>
                        <div class="p-4 rounded-2xl bg-slate-50 border-2 border-slate-200 text-xs text-slate-700 leading-relaxed font-mono whitespace-pre-wrap">
                            ${escapeHtml(item.bukti_portofolio)}
                        </div>
                    </div>
                `;
            }

            bodyEl.innerHTML = `
                <div class="space-y-5">
                    <!-- Badges & Date -->
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold border ${getCategoryBadge(item.kategori)}">
                                ${escapeHtml(item.kategori || 'Portofolio Siswa')}
                            </span>
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-mono font-bold uppercase bg-slate-100 text-slate-700 border border-slate-200">
                                ${escapeHtml(formatBadge)}
                            </span>
                        </div>
                        <span class="font-mono text-xs font-bold text-slate-400">
                            ${escapeHtml(item.tanggal || 'Terverifikasi')}
                        </span>
                    </div>

                    <!-- Project Title -->
                    <h2 class="text-xl sm:text-2xl font-black text-slate-900 leading-snug tracking-tight">
                        ${escapeHtml(item.portofolio)}
                    </h2>

                    <!-- Media Preview Box -->
                    ${previewMediaHtml}

                    <!-- Project Narrative / Description -->
                    <div class="space-y-2 p-4 rounded-2xl bg-slate-50 border-2 border-slate-200">
                        <h4 class="text-xs font-mono font-bold uppercase tracking-wider text-slate-500">Narasi Proyek &amp; Artefak Kompetensi:</h4>
                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                            ${escapeHtml(item.deskripsi || 'Artefak karya yang dihasilkan sebagai bagian dari kurikulum kejuruan dan asesmen portofolio mandiri siswa.')}
                        </p>
                    </div>

                    <!-- Student Author Card -->
                    <div class="p-4 rounded-2xl bg-white border-2 border-slate-300 shadow-2xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <img src="${author.pas_foto}" alt="${escapeHtml(author.nama)}" class="w-12 h-12 rounded-2xl object-cover border-2 border-slate-300 shrink-0">
                            <div>
                                <h3 class="text-sm font-black text-slate-900 leading-tight">${escapeHtml(author.nama)}</h3>
                                <div class="text-xs text-slate-500 font-mono mt-0.5">
                                    <span>NISN: ${escapeHtml(author.nisn)}</span> &bull; 
                                    <span class="font-bold text-slate-700">Kelas ${escapeHtml(author.kelas)}</span>
                                </div>
                            </div>
                        </div>
                        <button 
                            type="button" 
                            onclick="PresPorApp.closePortfolioDetail(); PresPorApp.searchNISN('${escapeHtml(author.nisn)}');"
                            class="btn-tactile btn-tactile-white px-3.5 py-1.5 text-xs font-bold shrink-0 self-stretch sm:self-auto"
                        >
                            Lihat Profil Lengkap Siswa &rarr;
                        </button>
                    </div>
                </div>
            `;

            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        },

        closePortfolioDetail() {
            const modal = document.getElementById('modal-portfolio-detail');
            if (modal) {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        },

        setupEscapeListener() {
            window.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    this.closeNISNModal();
                    this.closeEvidenceModal();
                    this.closePortfolioDetail();
                    this.closeActionModal();
                    this.closeAddPortoModal();
                    this.closeAddPrestasiModal();
                    this.closeWorkspaceMenu();
                    this.closeWorkspaceModal();
                }
            });

            // Close workspace menu when clicking outside
            document.addEventListener('click', (e) => {
                const menu = document.getElementById('dropdown-workspace-menu');
                const btn = document.getElementById('btn-workspace-menu');
                if (menu && !menu.classList.contains('hidden')) {
                    if (!menu.contains(e.target) && !btn?.contains(e.target)) {
                        menu.classList.add('hidden');
                    }
                }
            });
        },

        closeActionModal() {
            const modal = document.getElementById('modal-action');
            if (modal) {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        },

        // Toast Feedback System
        showToast(message, type = 'info') {
            const container = document.getElementById('toast-container');
            if (!container) return;

            const toast = document.createElement('div');
            const bgClass = type === 'error' ? 'bg-rose-900 text-white' : (type === 'success' ? 'bg-emerald-900 text-white' : 'bg-slate-900 text-white');
            toast.className = `toast-item flex items-center justify-between p-3.5 rounded-lg shadow-xl border border-slate-700 text-xs font-medium ${bgClass}`;
            toast.innerHTML = `
                <span>${escapeHtml(message)}</span>
                <button type="button" class="ml-3 text-slate-300 hover:text-white" onclick="this.parentElement.remove()">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            `;
            container.appendChild(toast);
            setTimeout(() => {
                if (toast && toast.parentElement) toast.remove();
            }, 4000);
        },

        homePrestasiPage: 1,
        homePrestasiPageSize: 5,

        prestasiPage: 1,
        prestasiPageSize: 10,

        mascotQuoteIndex: 0,
        mascotQuotes: [
            'Lagi sibuk verifikasi berkas...',
            'Sebentar ya, lagi kurasi data!',
            'Admin mode ON: Keyboard berasap!',
            'Ketik NISN di sebelah kanan ya!',
            'Data juara tervalidasi!',
            'Ngopi dulu sambil rekap prestasi...',
            '100% data resmi kesiswaan!'
        ],

        pokeMascot() {
            const figure = document.getElementById('pixel-mascot-figure');
            const hands = document.getElementById('pixel-mascot-hands');
            const bubbleText = document.getElementById('mascot-speech-bubble-text');
            const bubble = document.getElementById('mascot-speech-bubble');

            if (figure) {
                figure.classList.remove('mascot-poked');
                void figure.offsetWidth;
                figure.classList.add('mascot-poked');
                setTimeout(() => {
                    if (figure) figure.classList.remove('mascot-poked');
                }, 560);
            }

            if (hands) {
                hands.classList.remove('hands-poked');
                void hands.offsetWidth;
                hands.classList.add('hands-poked');
                setTimeout(() => {
                    if (hands) hands.classList.remove('hands-poked');
                }, 560);
            }

            if (bubbleText && this.mascotQuotes && this.mascotQuotes.length > 0) {
                this.mascotQuoteIndex = (this.mascotQuoteIndex + 1) % this.mascotQuotes.length;
                bubbleText.textContent = this.mascotQuotes[this.mascotQuoteIndex];
            }

            if (bubble) {
                bubble.classList.add('scale-110');
                setTimeout(() => {
                    if (bubble) bubble.classList.remove('scale-110');
                }, 200);
            }
        },

        // --- PAGE 1: HOME PAGE LOGIC (Simple Clean Excel-Style Table) ---
        renderHomePage() {
            const db = Store.get();

            // 1. KPI summary
            const verifiedCount = db.prestasi.filter(p => p.status === 'validated').length;
            const portofolioCount = db.portofolio.length;
            const studentCount = db.users.filter(u => u.role === 'user').length;

            const elVerified = document.getElementById('home-kpi-verified');
            const elPorto = document.getElementById('home-kpi-porto');
            const elStudent = document.getElementById('home-kpi-students');

            if (elVerified) elVerified.textContent = verifiedCount;
            if (elPorto) elPorto.textContent = portofolioCount;
            if (elStudent) elStudent.textContent = studentCount;

            // 2. Render Spreadsheet Table of Prestasi (Tanpa Foto, Tanpa NISN, dengan Tanggal & Detail)
            this.renderHomePrestasiList();
        },

        setHomePrestasiPage(page) {
            this.homePrestasiPage = page;
            this.renderHomePrestasiList();
        },

        renderHomePrestasiList() {
            const db = Store.get();
            const listContainer = document.getElementById('home-prestasi-list');
            const paginationContainer = document.getElementById('home-prestasi-pagination');
            if (!listContainer) return;

            const validatedList = db.prestasi.filter(p => p.status === 'validated');
            const totalItems = validatedList.length;
            const totalPages = Math.ceil(totalItems / this.homePrestasiPageSize) || 1;

            if (this.homePrestasiPage > totalPages) this.homePrestasiPage = totalPages;
            if (this.homePrestasiPage < 1) this.homePrestasiPage = 1;

            const startIndex = (this.homePrestasiPage - 1) * this.homePrestasiPageSize;
            const endIndex = Math.min(startIndex + this.homePrestasiPageSize, totalItems);
            const pageItems = validatedList.slice(startIndex, endIndex);

            if (pageItems.length === 0) {
                listContainer.innerHTML = '<div class="py-8 text-center text-xs text-slate-500 bg-white rounded-xl border border-slate-200">Belum ada prestasi terverifikasi.</div>';
                if (paginationContainer) paginationContainer.innerHTML = '';
                return;
            }

            const getBadgeColor = (bidangName) => {
                switch(bidangName) {
                    case 'Teknologi/IT': return 'bg-[#E0F2FE] text-[#0369A1] border-[#7DD3FC]';
                    case 'Sains': return 'bg-[#FFE4EC] text-[#9D174D] border-[#FF8DA1]';
                    case 'Seni': return 'bg-[#FFF275] text-[#1E293B] border-[#FDE047]';
                    case 'Olahraga': return 'bg-[#DCFCE7] text-[#166534] border-[#86EFAC]';
                    default: return 'bg-slate-100 text-slate-700 border-slate-300';
                }
            };

            // Render clean Excel spreadsheet format for desktop & streamlined stacked view for mobile
            listContainer.innerHTML = `
                <!-- Desktop Spreadsheet Table View (>= md) -->
                <div class="hidden md:block overflow-x-auto w-full rounded-2xl border-2 border-slate-300 bg-white shadow-xs">
                    <table class="table-excel">
                        <thead>
                            <tr>
                                <th class="w-32 whitespace-nowrap">Tanggal</th>
                                <th class="whitespace-nowrap">Nama Siswa</th>
                                <th class="whitespace-nowrap">Kelas</th>
                                <th class="whitespace-nowrap">Bidang</th>
                                <th>Capaian Prestasi</th>
                                <th class="w-24 text-center whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${pageItems.map(p => `
                                <tr>
                                    <td class="font-mono text-slate-600 font-semibold whitespace-nowrap">${escapeHtml(p.tanggal || '28 Okt 2024')}</td>
                                    <td class="font-bold text-slate-900 whitespace-nowrap">${escapeHtml(p.nama)}</td>
                                    <td class="text-slate-600 font-medium whitespace-nowrap">${escapeHtml(p.kelas)}</td>
                                    <td class="whitespace-nowrap">
                                        <span class="inline-block px-2 py-0.5 rounded text-[11px] font-bold border ${getBadgeColor(p.bidang_prestasi)}">
                                            ${escapeHtml(p.bidang_prestasi)}
                                        </span>
                                    </td>
                                    <td class="font-semibold text-slate-800">${escapeHtml(p.prestasi)}</td>
                                    <td class="text-center whitespace-nowrap">
                                        <button 
                                            type="button" 
                                            onclick="PresPorApp.openPrestasiDetail(${p.id_prestasi})" 
                                            class="btn-tactile btn-tactile-white px-3.5 py-1 text-xs"
                                        >
                                            Detail
                                        </button>
                                    </td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Responsive Clean Card-Row View (< md) -->
                <div class="md:hidden divide-y-2 divide-slate-100 rounded-2xl border-2 border-slate-300 bg-white shadow-xs overflow-hidden">
                    ${pageItems.map(p => `
                        <div class="p-4 space-y-2.5 hover:bg-slate-50 transition">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold border ${getBadgeColor(p.bidang_prestasi)}">
                                    ${escapeHtml(p.bidang_prestasi)}
                                </span>
                                <span class="font-mono text-[11px] font-semibold text-slate-400">
                                    ${escapeHtml(p.tanggal || '28 Okt 2024')}
                                </span>
                            </div>
                            <h3 class="text-sm font-bold text-slate-900 leading-snug">
                                ${escapeHtml(p.prestasi)}
                            </h3>
                            <div class="flex items-center justify-between pt-2 border-t border-slate-100 gap-2">
                                <div class="text-xs">
                                    <span class="font-bold text-slate-800">${escapeHtml(p.nama)}</span>
                                    <span class="text-slate-400 font-mono text-[11px]"> &bull; ${escapeHtml(p.kelas)}</span>
                                </div>
                                <button 
                                    type="button" 
                                    onclick="PresPorApp.openPrestasiDetail(${p.id_prestasi})" 
                                    class="btn-tactile btn-tactile-white px-3 py-1 text-xs shrink-0"
                                >
                                    Detail
                                </button>
                            </div>
                        </div>
                    `).join('')}
                </div>
            `;

            // Pagination Controls
            if (paginationContainer) {
                let pagesHtml = '';
                for (let i = 1; i <= totalPages; i++) {
                    if (i === this.homePrestasiPage) {
                        pagesHtml += `<button type="button" class="btn-tactile btn-tactile-dark w-8 h-8 text-xs font-bold">${i}</button>`;
                    } else {
                        pagesHtml += `<button type="button" onclick="PresPorApp.setHomePrestasiPage(${i})" class="btn-tactile btn-tactile-white w-8 h-8 text-xs font-bold">${i}</button>`;
                    }
                }

                const prevDisabled = this.homePrestasiPage === 1;
                const nextDisabled = this.homePrestasiPage === totalPages;

                paginationContainer.innerHTML = `
                    <div class="text-xs font-bold text-slate-500 font-mono text-center sm:text-left">
                        Menampilkan ${startIndex + 1}-${endIndex} dari ${totalItems} data prestasi
                    </div>
                    <div class="flex items-center justify-center sm:justify-end gap-1.5 flex-wrap">
                        <button 
                            type="button" 
                            onclick="PresPorApp.setHomePrestasiPage(${this.homePrestasiPage - 1})" 
                            class="btn-tactile btn-tactile-white px-3 py-1.5 text-xs font-bold ${prevDisabled ? 'opacity-40 cursor-not-allowed pointer-events-none' : ''}"
                            ${prevDisabled ? 'disabled' : ''}
                        >
                            &larr; Sebelumnya
                        </button>
                        <div class="flex items-center gap-1 mx-1">
                            ${pagesHtml}
                        </div>
                        <button 
                            type="button" 
                            onclick="PresPorApp.setHomePrestasiPage(${this.homePrestasiPage + 1})" 
                            class="btn-tactile btn-tactile-white px-3 py-1.5 text-xs font-bold ${nextDisabled ? 'opacity-40 cursor-not-allowed pointer-events-none' : ''}"
                            ${nextDisabled ? 'disabled' : ''}
                        >
                            Selanjutnya &rarr;
                        </button>
                    </div>
                `;
            }
        },

        openPrestasiDetail(id) {
            const db = Store.get();
            const item = db.prestasi.find(p => p.id_prestasi === id);
            if (!item) return;

            const modal = document.getElementById('modal-evidence');
            const titleEl = document.getElementById('modal-evidence-title');
            const bodyEl = document.getElementById('modal-evidence-body');
            if (!modal || !titleEl || !bodyEl) return;

            const sess = Session.get();
            const isPrivileged = sess && (sess.role === 'admin' || (sess.user && sess.user.nisn === item.nisn));
            const handleSlug = item.nama.toLowerCase().replace(/\s+/g, '-');

            titleEl.textContent = 'Kartu Prestasi Siswa : ' + item.nama;
            bodyEl.innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start text-left">
                    
                    <!-- Left Sidebar Column: Large Avatar, Info, Action Button -->
                    <div class="md:col-span-4 lg:col-span-4 space-y-4 text-center md:text-left">
                        <div class="relative inline-block w-40 h-40 sm:w-48 sm:h-48 mx-auto md:mx-0">
                            <img 
                                src="${item.pas_foto}" 
                                alt="${escapeHtml(item.nama)}" 
                                class="w-full h-full rounded-full object-cover border-4 border-slate-300 shadow-sm"
                            >
                            <div class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-slate-900 border-2 border-white flex items-center justify-center text-sm shadow-sm" title="Peraih Prestasi">
                                🏆
                            </div>
                        </div>

                        <div class="space-y-1">
                            <h3 class="text-xl font-black text-slate-900 leading-tight">${escapeHtml(item.nama)}</h3>
                            <div class="text-xs font-mono text-slate-500 font-bold">${isPrivileged ? `@${escapeHtml(item.nisn)}` : `@${handleSlug}`}</div>
                        </div>

                        <button 
                            type="button" 
                            onclick="PresPorApp.closeEvidenceModal(); PresPorApp.searchNISN('${item.nisn}');" 
                            class="btn-tactile btn-tactile-white w-full py-2 text-xs font-bold"
                        >
                            Buka Profil Siswa
                        </button>

                        <div class="space-y-2 text-xs text-slate-600 font-medium pt-2 border-t border-slate-200">
                            <div class="flex items-center justify-center md:justify-start gap-2">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                                <span>Kelas ${escapeHtml(item.kelas)}</span>
                            </div>
                            <div class="flex items-center justify-center md:justify-start gap-2 font-mono">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                <span>${escapeHtml(item.tanggal || '28 Okt 2024')}</span>
                            </div>
                            <div class="flex items-center justify-center md:justify-start gap-2">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                                <span>Bidang: ${escapeHtml(item.bidang_prestasi)}</span>
                            </div>
                            ${isPrivileged ? `
                                <div class="flex items-center justify-center md:justify-start gap-2 font-mono">
                                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                                    <span>NISN: <strong class="text-slate-900">${escapeHtml(item.nisn)}</strong></span>
                                </div>
                            ` : ''}
                        </div>
                    </div>

                    <!-- Right Main Column: Simple & Focused on Prestasi & Bukti Sertifikat -->
                    <div class="md:col-span-8 lg:col-span-8 space-y-4">
                        <div class="rounded-2xl border-2 border-slate-300 bg-white shadow-xs p-6 space-y-4">
                            
                            <!-- Header: Judul Prestasi & Status Badge -->
                            <div class="space-y-2">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#DCFCE7] text-[#166534] border border-[#86EFAC]">
                                        <span class="w-2 h-2 rounded-full bg-[#16A34A]"></span> Tervalidasi Resmi
                                    </span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#E0F2FE] text-[#0369A1] border border-[#7DD3FC]">
                                        Bidang: ${escapeHtml(item.bidang_prestasi)}
                                    </span>
                                </div>
                                <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-snug">
                                    ${escapeHtml(item.prestasi)}
                                </h3>
                            </div>

                            <!-- Dokumen Bukti Sertifikat Besar -->
                            <div class="space-y-2 pt-2 border-t border-slate-200">
                                <div class="flex items-center justify-between text-xs font-bold text-slate-700">
                                    <span>Dokumen Bukti Sertifikat</span>
                                    <a href="${item.bukti_prestasi}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">
                                        Buka Ukuran Asli &rarr;
                                    </a>
                                </div>
                                <div class="rounded-xl border-2 border-slate-300 overflow-hidden bg-slate-950">
                                    <img src="${item.bukti_prestasi}" alt="${escapeHtml(item.prestasi)}" class="w-full max-h-[360px] object-contain">
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            `;

            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        },

        // --- PAGE 2: PRESTASI PUBLIK LOGIC (Clean Spreadsheet Directory) ---
        renderPrestasiPage() {
            this.filterPrestasi();
        },

        togglePrestasiFilterExpand() {
            const panel = document.getElementById('prestasi-filter-panel');
            const btn = document.getElementById('btn-toggle-filter');
            const chevron = document.getElementById('filter-chevron-icon');
            if (!panel) return;

            const isHidden = panel.classList.contains('hidden');
            if (isHidden) {
                panel.classList.remove('hidden');
                if (btn) btn.setAttribute('aria-expanded', 'true');
                if (chevron) chevron.classList.add('rotate-180');
            } else {
                panel.classList.add('hidden');
                if (btn) btn.setAttribute('aria-expanded', 'false');
                if (chevron) chevron.classList.remove('rotate-180');
            }
        },

        setPrestasiPage(page) {
            this.prestasiPage = page;
            this.filterPrestasi(false);
            const container = document.getElementById('prestasi-grid-container');
            if (container) {
                container.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        },

        clearSearchFilter() {
            const search = document.getElementById('filter-search');
            if (search) search.value = '';
            const clearBtn = document.getElementById('clear-search-btn');
            if (clearBtn) clearBtn.classList.add('hidden');
            this.filterPrestasi(true);
        },

        filterPrestasi(resetPage = true) {
            if (resetPage) {
                this.prestasiPage = 1;
            }

            const db = Store.get();
            const searchInput = document.getElementById('filter-search');
            const keyword = (searchInput?.value || '').toLowerCase().trim();
            const clearBtn = document.getElementById('clear-search-btn');
            if (clearBtn) {
                if (keyword) clearBtn.classList.remove('hidden');
                else clearBtn.classList.add('hidden');
            }

            const kelas = document.getElementById('filter-kelas')?.value || 'semua';
            const bidang = document.getElementById('filter-bidang')?.value || 'semua';

            // Filter active status & indicator
            const isFilterActive = (kelas !== 'semua' || bidang !== 'semua');
            const indicator = document.getElementById('filter-active-indicator');
            if (indicator) {
                indicator.classList.toggle('hidden', !isFilterActive);
            }
            const filterStatus = document.getElementById('prestasi-filter-status');
            if (filterStatus) {
                filterStatus.textContent = isFilterActive ? 'Filter aktif diterapkan' : 'Semua data ditampilkan';
            }

            // Filter only validated achievements for public directory
            let results = db.prestasi.filter(p => p.status === 'validated');

            if (kelas !== 'semua') {
                results = results.filter(p => p.kelas === kelas);
            }
            if (bidang !== 'semua') {
                results = results.filter(p => p.bidang_prestasi === bidang);
            }
            if (keyword) {
                results = results.filter(p => 
                    p.prestasi.toLowerCase().includes(keyword) ||
                    p.nama.toLowerCase().includes(keyword) ||
                    p.nisn.includes(keyword) ||
                    (p.bidang_prestasi && p.bidang_prestasi.toLowerCase().includes(keyword))
                );
            }

            const container = document.getElementById('prestasi-grid-container');
            const paginationContainer = document.getElementById('prestasi-pagination');
            if (!container) return;

            if (results.length === 0) {
                container.innerHTML = `
                    <div class="py-12 px-6 text-center bg-white rounded-2xl border-2 border-slate-300 shadow-xs space-y-3">
                        <p class="text-sm font-bold text-slate-800">Tidak ada data prestasi yang sesuai dengan kriteria pencarian.</p>
                        <button type="button" onclick="PresPorApp.resetPrestasiFilters()" class="btn-tactile btn-tactile-dark px-4 py-2 text-xs">
                            Atur Ulang Filter
                        </button>
                    </div>
                `;
                if (paginationContainer) paginationContainer.innerHTML = '';
                return;
            }

            // Pagination calculation
            const totalItems = results.length;
            const pageSize = this.prestasiPageSize || 10;
            const totalPages = Math.ceil(totalItems / pageSize) || 1;
            if (this.prestasiPage > totalPages) this.prestasiPage = totalPages;
            if (this.prestasiPage < 1) this.prestasiPage = 1;

            const startIndex = (this.prestasiPage - 1) * pageSize;
            const endIndex = Math.min(startIndex + pageSize, totalItems);
            const pageItems = results.slice(startIndex, endIndex);

            // Badge styling for bidang prestasi
            const getBadgeColor = (bidangName) => {
                switch(bidangName) {
                    case 'Teknologi/IT': return 'bg-[#E0F2FE] text-[#0369A1] border-[#7DD3FC]';
                    case 'Sains': return 'bg-[#FFE4EC] text-[#9D174D] border-[#FF8DA1]';
                    case 'Seni': return 'bg-[#FFF275] text-[#1E293B] border-[#FDE047]';
                    case 'Olahraga': return 'bg-[#DCFCE7] text-[#166534] border-[#86EFAC]';
                    default: return 'bg-slate-100 text-slate-700 border-slate-300';
                }
            };

            // RENDER: EXCEL SPREADSHEET (Desktop) & STREAMLINED CARD-ROW (Mobile)
            container.innerHTML = `
                <!-- Desktop Spreadsheet Table View (>= md) -->
                <div class="hidden md:block overflow-x-auto w-full rounded-2xl border-2 border-slate-300 bg-white shadow-xs">
                    <table class="table-excel">
                        <thead>
                            <tr>
                                <th class="w-32 whitespace-nowrap">Tanggal</th>
                                <th class="whitespace-nowrap">Nama Siswa</th>
                                <th class="whitespace-nowrap">Kelas</th>
                                <th class="whitespace-nowrap">Bidang</th>
                                <th>Capaian Prestasi</th>
                                <th class="w-36 text-center whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${pageItems.map(p => `
                                <tr>
                                    <td class="font-mono text-slate-600 font-semibold whitespace-nowrap">${escapeHtml(p.tanggal || '28 Okt 2024')}</td>
                                    <td class="font-bold text-slate-900 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <img src="${p.pas_foto}" alt="${escapeHtml(p.nama)}" class="w-6 h-6 rounded-md object-cover border border-slate-300 shrink-0">
                                            <button type="button" onclick="PresPorApp.searchNISN('${p.nisn}')" class="font-bold hover:text-blue-900 hover:underline">
                                                ${escapeHtml(p.nama)}
                                            </button>
                                        </div>
                                    </td>
                                    <td class="text-slate-600 font-medium whitespace-nowrap">${escapeHtml(p.kelas)}</td>
                                    <td class="whitespace-nowrap">
                                        <span class="inline-block px-2 py-0.5 rounded text-[11px] font-bold border ${getBadgeColor(p.bidang_prestasi)}">
                                            ${escapeHtml(p.bidang_prestasi)}
                                        </span>
                                    </td>
                                    <td class="font-semibold text-slate-800">${escapeHtml(p.prestasi)}</td>
                                    <td class="text-center whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <button 
                                                type="button" 
                                                onclick="PresPorApp.openEvidence('${escapeHtml(p.prestasi)}', 'img', '${p.bukti_prestasi}')" 
                                                class="btn-tactile btn-tactile-white px-2.5 py-1 text-xs"
                                                title="Lihat Sertifikat"
                                            >
                                                Bukti
                                            </button>
                                            <button 
                                                type="button" 
                                                onclick="PresPorApp.openPrestasiDetail(${p.id_prestasi})" 
                                                class="btn-tactile btn-tactile-dark px-3 py-1 text-xs"
                                                title="Detail Kartu Prestasi"
                                            >
                                                Detail
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Responsive Clean Card-Row View (< md) -->
                <div class="md:hidden divide-y-2 divide-slate-100 rounded-2xl border-2 border-slate-300 bg-white shadow-xs overflow-hidden">
                    ${pageItems.map(p => `
                        <div class="p-4 space-y-2.5 hover:bg-slate-50 transition">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold border ${getBadgeColor(p.bidang_prestasi)}">
                                    ${escapeHtml(p.bidang_prestasi)}
                                </span>
                                <span class="font-mono text-[11px] font-semibold text-slate-400">
                                    ${escapeHtml(p.tanggal || '28 Okt 2024')}
                                </span>
                            </div>
                            <h3 class="text-sm font-bold text-slate-900 leading-snug">
                                ${escapeHtml(p.prestasi)}
                            </h3>
                            <div class="flex items-center justify-between pt-2 border-t border-slate-100 gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <img src="${p.pas_foto}" alt="${escapeHtml(p.nama)}" class="w-6 h-6 rounded-md object-cover border border-slate-300 shrink-0">
                                    <div class="text-xs truncate">
                                        <button type="button" onclick="PresPorApp.searchNISN('${p.nisn}')" class="font-bold text-slate-800 hover:text-blue-900 hover:underline">
                                            ${escapeHtml(p.nama)}
                                        </button>
                                        <span class="text-slate-400 font-mono text-[11px]"> &bull; ${escapeHtml(p.kelas)}</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button 
                                        type="button" 
                                        onclick="PresPorApp.openEvidence('${escapeHtml(p.prestasi)}', 'img', '${p.bukti_prestasi}')" 
                                        class="btn-tactile btn-tactile-white px-2.5 py-1 text-xs"
                                        title="Lihat Sertifikat"
                                    >
                                        Bukti
                                    </button>
                                    <button 
                                        type="button" 
                                        onclick="PresPorApp.openPrestasiDetail(${p.id_prestasi})" 
                                        class="btn-tactile btn-tactile-dark px-3 py-1 text-xs"
                                        title="Detail Kartu Prestasi"
                                    >
                                        Detail
                                    </button>
                                </div>
                            </div>
                        </div>
                    `).join('')}
                </div>
            `;

            // Pagination Controls (Exact same tactile style as landing page)
            if (paginationContainer) {
                if (totalPages <= 1) {
                    paginationContainer.innerHTML = `
                        <div class="text-xs font-bold text-slate-500 font-mono">
                            Menampilkan ${totalItems} data prestasi terverifikasi
                        </div>
                    `;
                } else {
                    let pagesHtml = '';
                    for (let i = 1; i <= totalPages; i++) {
                        if (i === this.prestasiPage) {
                            pagesHtml += `<button type="button" class="btn-tactile btn-tactile-dark w-8 h-8 text-xs font-bold">${i}</button>`;
                        } else {
                            pagesHtml += `<button type="button" onclick="PresPorApp.setPrestasiPage(${i})" class="btn-tactile btn-tactile-white w-8 h-8 text-xs font-bold">${i}</button>`;
                        }
                    }

                    const prevDisabled = this.prestasiPage === 1;
                    const nextDisabled = this.prestasiPage === totalPages;

                    paginationContainer.innerHTML = `
                        <div class="text-xs font-bold text-slate-500 font-mono">
                            Menampilkan ${startIndex + 1}-${endIndex} dari ${totalItems} data prestasi
                        </div>
                        <div class="flex items-center gap-1.5">
                            <button 
                                type="button" 
                                onclick="PresPorApp.setPrestasiPage(${this.prestasiPage - 1})" 
                                class="btn-tactile btn-tactile-white px-3 py-1.5 text-xs font-bold ${prevDisabled ? 'opacity-40 cursor-not-allowed pointer-events-none' : ''}"
                                ${prevDisabled ? 'disabled' : ''}
                            >
                                &larr; Sebelumnya
                            </button>
                            <div class="flex items-center gap-1 mx-1">
                                ${pagesHtml}
                            </div>
                            <button 
                                type="button" 
                                onclick="PresPorApp.setPrestasiPage(${this.prestasiPage + 1})" 
                                class="btn-tactile btn-tactile-white px-3 py-1.5 text-xs font-bold ${nextDisabled ? 'opacity-40 cursor-not-allowed pointer-events-none' : ''}"
                                ${nextDisabled ? 'disabled' : ''}
                            >
                                Selanjutnya &rarr;
                            </button>
                        </div>
                    `;
                }
            }
        },

        resetPrestasiFilters() {
            const search = document.getElementById('filter-search');
            const kelas = document.getElementById('filter-kelas');
            const bidang = document.getElementById('filter-bidang');
            const clearBtn = document.getElementById('clear-search-btn');
            if (search) search.value = '';
            if (clearBtn) clearBtn.classList.add('hidden');
            if (kelas) kelas.value = 'semua';
            if (bidang) bidang.value = 'semua';
            this.prestasiPage = 1;
            this.filterPrestasi(true);
        },

        // Trigger "+ Ajukan Prestasi" from Prestasi page
        handleAjukanPrestasiClick() {
            const sess = Session.get();
            if (sess.role !== 'user' || !sess.user) {
                this.showToast('Silakan login terlebih dahulu sebagai Siswa untuk mengajukan prestasi.', 'error');
                setTimeout(() => { window.location.href = this.getPath('auth/login.html'); }, 1000);
                return;
            }
            window.location.href = this.getPath('siswa/dashboard.html?tab=prestasi');
        },

        // --- PAGE 3: PORTOFOLIO PUBLIK LOGIC (FUNIMATED TACTILE) ---
        portoQuickFilter: 'semua',

        renderPortofolioPage() {
            this.filterPortofolio();
        },

        clearPortoSearch() {
            const input = document.getElementById('porto-filter-search');
            if (input) {
                input.value = '';
                input.focus();
            }
            const clearBtn = document.getElementById('porto-clear-search-btn');
            if (clearBtn) clearBtn.classList.add('hidden');
            this.filterPortofolio();
        },

        setPortoQuickFilter(kategori) {
            this.portoQuickFilter = kategori;
            const katSelect = document.getElementById('porto-filter-kategori');
            if (katSelect) katSelect.value = kategori;
            this.filterPortofolio();
        },

        togglePortoFilterExpand() {
            const panel = document.getElementById('porto-filter-panel') || document.getElementById('porto-advanced-drawer');
            const chevron = document.getElementById('porto-filter-chevron-icon') || document.getElementById('arrow-toggle-porto-filter');
            const btn = document.getElementById('btn-toggle-porto-filter');
            if (panel) {
                const isHidden = panel.classList.toggle('hidden');
                if (btn) btn.setAttribute('aria-expanded', String(!isHidden));
                if (chevron) {
                    if (isHidden) {
                        chevron.classList.remove('rotate-180');
                    } else {
                        chevron.classList.add('rotate-180');
                    }
                }
            }
        },

        togglePortoAdvancedFilter() {
            this.togglePortoFilterExpand();
        },

        resetPortoFilters() {
            const search = document.getElementById('porto-filter-search');
            const kategori = document.getElementById('porto-filter-kategori');
            const kelas = document.getElementById('porto-filter-kelas');
            const tipe = document.getElementById('porto-filter-tipe');
            const clearBtn = document.getElementById('porto-clear-search-btn');
            if (search) search.value = '';
            if (clearBtn) clearBtn.classList.add('hidden');
            if (kategori) kategori.value = 'semua';
            if (kelas) kelas.value = 'semua';
            if (tipe) tipe.value = 'semua';
            this.portoQuickFilter = 'semua';
            this.filterPortofolio();
        },

        filterPortofolio() {
            const db = Store.get();
            const keyword = (document.getElementById('porto-filter-search')?.value || '').toLowerCase().trim();
            const kategoriSelect = document.getElementById('porto-filter-kategori');
            const kategori = (kategoriSelect ? kategoriSelect.value : this.portoQuickFilter) || 'semua';
            const kelas = document.getElementById('porto-filter-kelas')?.value || 'semua';
            const tipe = document.getElementById('porto-filter-tipe')?.value || 'semua';

            // Update Bento Hero Stats if present
            const statTotal = document.getElementById('porto-stat-total');
            if (statTotal) statTotal.textContent = `${db.portofolio.length} Karya`;
            const statKategori = document.getElementById('porto-stat-kategori');
            if (statKategori) {
                const uniqueCategories = new Set(db.portofolio.map(p => p.kategori || 'Lainnya'));
                statKategori.textContent = `${uniqueCategories.size} Kategori`;
            }

            // Toggle Clear Search Button
            const clearBtn = document.getElementById('porto-clear-search-btn');
            if (clearBtn) {
                clearBtn.classList.toggle('hidden', !keyword);
            }

            // Toggle Filter Active Indicator
            const isFilterActive = (kategori !== 'semua') || (kelas !== 'semua') || (tipe !== 'semua');
            const filterActiveIndicator = document.getElementById('porto-filter-active-indicator') || document.getElementById('porto-filter-active-pill');
            if (filterActiveIndicator) {
                filterActiveIndicator.classList.toggle('hidden', !isFilterActive);
            }

            let results = [...db.portofolio];

            if (kategori !== 'semua') {
                results = results.filter(p => p.kategori === kategori);
            }
            if (kelas !== 'semua') {
                results = results.filter(p => (p.kelas || '').startsWith(kelas));
            }
            if (tipe !== 'semua') {
                results = results.filter(p => p.tipe_bukti === tipe);
            }
            if (keyword) {
                results = results.filter(p => 
                    p.portofolio.toLowerCase().includes(keyword) ||
                    p.nama.toLowerCase().includes(keyword) ||
                    p.nisn.includes(keyword) ||
                    (p.kategori && p.kategori.toLowerCase().includes(keyword)) ||
                    (p.deskripsi && p.deskripsi.toLowerCase().includes(keyword))
                );
            }

            const statusEl = document.getElementById('porto-filter-status');
            if (statusEl) {
                if (isFilterActive || keyword) {
                    statusEl.textContent = `Menampilkan ${results.length} portofolio`;
                } else {
                    statusEl.textContent = `Semua data ditampilkan (${results.length} portofolio)`;
                }
            }

            const countEl = document.getElementById('porto-count-badge');
            if (countEl) {
                countEl.textContent = `Menampilkan ${results.length} portofolio`;
            }

            const container = document.getElementById('porto-grid-container');
            if (!container) return;

            if (results.length === 0) {
                container.innerHTML = `
                    <div class="col-span-full py-12 px-6 text-center bg-white rounded-2xl border-2 border-slate-300 shadow-xs space-y-3">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 border-2 border-blue-200 text-blue-700 mx-auto flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </div>
                        <h4 class="text-sm sm:text-base font-black text-slate-900">Tidak Ada Portofolio yang Sesuai</h4>
                        <p class="text-xs text-slate-500 max-w-sm mx-auto leading-relaxed">Coba ubah kata kunci pencarian atau sesuaikan opsi filter.</p>
                        <button type="button" onclick="PresPorApp.resetPortoFilters()" class="btn-tactile btn-tactile-dark px-4 py-2 text-xs font-bold inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            <span>Atur Ulang Filter</span>
                        </button>
                    </div>
                `;
                return;
            }

            container.innerHTML = results.map(p => {
                const thumb = p.thumbnail || p.bukti_portofolio || 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&auto=format&fit=crop&q=80';
                
                return `
                    <div class="card-porto-funimated group cursor-pointer p-3.5 bg-white space-y-3" onclick="PresPorApp.openPortfolioDetail(${p.id_portofolio})">
                        <!-- Media Thumbnail -->
                        <div class="w-full h-44 sm:h-48 rounded-2xl overflow-hidden bg-slate-900 relative">
                            <img 
                                src="${thumb}" 
                                alt="${escapeHtml(p.portofolio)}" 
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                loading="lazy"
                            >
                        </div>

                        <!-- Judul Proyek Saja -->
                        <div class="px-1 flex-1 min-h-[44px] flex items-center">
                            <h3 
                                class="text-sm sm:text-base font-extrabold text-slate-900 leading-snug line-clamp-2 group-hover:text-blue-700 transition"
                                title="${escapeHtml(p.portofolio)}"
                            >
                                ${escapeHtml(p.portofolio)}
                            </h3>
                        </div>

                        <!-- Bar Siswa & Detail -->
                        <div class="pt-2.5 border-t border-slate-100 flex items-center justify-between gap-2 px-1">
                            <div class="flex items-center gap-2 min-w-0 flex-1 truncate" onclick="event.stopPropagation()">
                                <img 
                                    src="${p.pas_foto}" 
                                    alt="${escapeHtml(p.nama)}" 
                                    class="w-7 h-7 sm:w-8 sm:h-8 rounded-full object-cover border border-slate-200 shrink-0"
                                >
                                <div class="text-xs min-w-0 truncate">
                                    <button 
                                        type="button" 
                                        onclick="PresPorApp.searchNISN('${p.nisn}')" 
                                        class="font-bold text-slate-800 hover:text-blue-700 block truncate text-left"
                                    >
                                        ${escapeHtml(p.nama)}
                                    </button>
                                    <span class="text-slate-400 font-mono text-[10px] block truncate">
                                        Kelas ${escapeHtml(p.kelas)}
                                    </span>
                                </div>
                            </div>
                            <button 
                                type="button" 
                                class="btn-tactile btn-tactile-dark px-3 py-1.5 rounded-xl text-xs font-bold inline-flex items-center gap-1 shrink-0"
                            >
                                <span>Detail</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                        </div>
                    </div>
                `;
            }).join('');
        },

        handleUploadPortofolioClick() {
            const sess = Session.get();
            if (sess.role !== 'user' || !sess.user) {
                this.showToast('Silakan login terlebih dahulu sebagai Siswa untuk mengunggah portofolio.', 'error');
                setTimeout(() => { window.location.href = this.getPath('auth/login.html'); }, 1000);
                return;
            }
            window.location.href = this.getPath('siswa/dashboard.html?tab=portofolio');
        },

        // --- PAGE 4: LOGIN & REGISTRASI LOGIC ---
        renderLoginPage() {
            // Check if already logged in
            const sess = Session.get();
            if (sess.role === 'user') {
                window.location.href = this.getPath('siswa/dashboard.html');
                return;
            } else if (sess.role === 'admin') {
                window.location.href = this.getPath('admin/dashboard.html');
                return;
            }
        },

        handleLoginSubmit(e) {
            e.preventDefault();
            const form = e.target;
            const identifier = form.identifier.value.trim();
            const password = form.password.value;

            const db = Store.get();
            const matchedUser = db.users.find(u => 
                (u.nisn.toLowerCase() === identifier.toLowerCase() || u.gmail.toLowerCase() === identifier.toLowerCase()) && 
                u.password === password
            );

            if (!matchedUser) {
                this.showToast('Identitas (NISN/Gmail) atau kata sandi tidak cocok.', 'error');
                return;
            }

            Session.set(matchedUser.role, matchedUser);
            this.showToast('Berhasil masuk sebagai ' + matchedUser.nama, 'success');

            setTimeout(() => {
                if (matchedUser.role === 'admin') {
                    window.location.href = this.getPath('admin/dashboard.html');
                } else {
                    window.location.href = this.getPath('siswa/dashboard.html');
                }
            }, 800);
        },

        handleRegisterSubmit(e) {
            e.preventDefault();
            const form = e.target;
            const nisn = form.nisn.value.trim();
            const nama = form.nama.value.trim();
            const kelas = form.kelas.value.trim();
            const alamat = form.alamat.value.trim();
            const gmail = form.gmail.value.trim();
            const password = form.password.value;
            let pas_foto = form.pas_foto.value.trim();

            if (!pas_foto) {
                pas_foto = 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=240&h=240&fit=crop&crop=faces';
            }

            const db = Store.get();
            if (db.users.some(u => u.nisn === nisn)) {
                this.showToast('NISN sudah terdaftar dalam sistem.', 'error');
                return;
            }

            const newUser = {
                id_user: Date.now(),
                nisn,
                nama,
                kelas,
                alamat,
                gmail,
                pas_foto,
                password,
                role: 'user'
            };

            db.users.push(newUser);
            Store.save(db);

            Session.set('user', newUser);
            this.showToast('Akun siswa berhasil didaftarkan. Mengalihkan ke Dashboard...', 'success');

            setTimeout(() => {
                window.location.href = this.getPath('siswa/dashboard.html');
            }, 1000);
        },

        fillQuickLogin(role) {
            const form = document.getElementById('form-login');
            if (!form) return;
            if (role === 'siswa') {
                form.identifier.value = '0067823411';
                form.password.value = 'password123';
            } else if (role === 'admin') {
                form.identifier.value = 'admin@prespor.sch.id';
                form.password.value = 'admin';
            }
        },

        logout() {
            Session.clear();
            this.showToast('Anda telah keluar dari akun.', 'info');
            setTimeout(() => {
                window.location.href = this.getPath('auth/login.html');
            }, 500);
        },

        // --- PAGE 5: DASHBOARD SISWA LOGIC ---
        renderDashboardPage() {
            if (document.body.dataset.backend === 'true') {
                const urlParams = new URLSearchParams(window.location.search);
                const tab = urlParams.get('tab');
                if (tab === 'portofolio') {
                    this.switchDashboardTab('portofolio');
                } else if (tab === 'prestasi') {
                    this.switchDashboardTab('prestasi');
                } else {
                    this.switchDashboardTab('readme');
                }
                this.renderReadmeBento();
                this.renderBentoBoxesVisibility();
                return;
            }
            const sess = Session.get();
            if (sess.role !== 'user' || !sess.user) {
                // If not logged in as student, fallback to student demo
                const db = Store.get();
                const demoStudent = db.users.find(u => u.role === 'user') || db.users[0];
                Session.set('user', demoStudent);
                this.showToast('Masuk dalam mode simulasi Siswa (' + demoStudent.nama + ')', 'info');
            }

            const currentStudent = Session.get().user;
            const db = Store.get();

            // Populate Student Card
            const cardAvatar = document.getElementById('student-card-avatar');
            const cardName = document.getElementById('student-card-name');
            const cardNISN = document.getElementById('student-card-nisn');
            const cardKelas = document.getElementById('student-card-kelas');
            const cardGmail = document.getElementById('student-card-gmail');
            const cardAlamat = document.getElementById('student-card-alamat');

            if (cardAvatar) cardAvatar.src = currentStudent.pas_foto;
            if (cardName) cardName.textContent = currentStudent.nama;
            if (cardNISN) cardNISN.textContent = currentStudent.nisn;
            if (cardKelas) cardKelas.textContent = currentStudent.kelas;
            if (cardGmail) cardGmail.textContent = currentStudent.gmail;
            if (cardAlamat) cardAlamat.textContent = currentStudent.alamat;

            // GitHub Style Elements in Dashboard
            const handleSlug = currentStudent.nama.toLowerCase().replace(/\s+/g, '-');
            const cardHandle = document.getElementById('student-card-handle');
            const cardReadmeTitle = document.getElementById('student-card-readme-title');
            const cardReadmeHeading = document.getElementById('student-card-readme-heading');
            const cardStats = document.getElementById('student-card-stats');
            const kpiChip = document.getElementById('student-kpi-chip');
            const whoamiKelas = document.getElementById('student-whoami-kelas');
            const featuredWorksRows = document.getElementById('student-featured-works-rows');

            if (cardHandle) cardHandle.textContent = '@' + handleSlug;
            if (cardReadmeTitle) cardReadmeTitle.textContent = handleSlug + ' / README.md';
            if (cardReadmeHeading) cardReadmeHeading.textContent = '@' + currentStudent.nama;
            if (whoamiKelas) whoamiKelas.textContent = 'Kelas ' + currentStudent.kelas;

            const myPrestasi = db.prestasi.filter(p => p.nisn === currentStudent.nisn);
            const myPorto = db.portofolio.filter(p => p.nisn === currentStudent.nisn);
            if (cardStats) cardStats.textContent = `${myPrestasi.length} Prestasi • ${myPorto.length} Portofolio`;
            if (kpiChip) kpiChip.textContent = `● ${myPrestasi.length} prestasi // ${myPorto.length} portofolio`;

            // Render Bento README Box & Visibility
            this.renderReadmeBento();
            this.renderBentoBoxesVisibility();

            // Render Featured Works Table
            this.renderFeaturedWorks();

            // Render My Prestasi List
            this.renderStudentPrestasiList();

            // Render My Portofolio List
            this.renderStudentPortofolioList();

            // Check URL param for tab
            const urlParams = new URLSearchParams(window.location.search);
            const tab = urlParams.get('tab');
            if (tab === 'portofolio') {
                this.switchDashboardTab('portofolio');
            } else if (tab === 'prestasi') {
                this.switchDashboardTab('prestasi');
            } else {
                this.switchDashboardTab('readme');
            }
        },

        switchDashboardTab(tabName) {
            const tabReadme = document.getElementById('tab-content-readme');
            const tabPrestasi = document.getElementById('tab-content-prestasi');
            const tabPorto = document.getElementById('tab-content-portofolio');

            const btnReadme = document.getElementById('btn-tab-readme');
            const btnPrestasi = document.getElementById('btn-tab-prestasi');
            const btnPorto = document.getElementById('btn-tab-portofolio');

            const allTabs = [tabReadme, tabPrestasi, tabPorto];
            const allBtns = [btnReadme, btnPrestasi, btnPorto];

            allTabs.forEach(el => el?.classList.add('hidden'));
            allBtns.forEach(btn => {
                if (btn) {
                    btn.className = 'px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-200/60 transition flex items-center gap-1.5 shrink-0 whitespace-nowrap min-touch-target';
                }
            });

            const activeBlueClass = 'px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 bg-blue-900 text-white shadow-xs shrink-0 whitespace-nowrap min-touch-target';

            if (tabName === 'prestasi') {
                tabPrestasi?.classList.remove('hidden');
                if (btnPrestasi) btnPrestasi.className = activeBlueClass;
            } else if (tabName === 'portofolio') {
                tabPorto?.classList.remove('hidden');
                if (btnPorto) btnPorto.className = activeBlueClass;
            } else {
                tabReadme?.classList.remove('hidden');
                if (btnReadme) btnReadme.className = 'px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 bg-slate-900 text-white shadow-xs shrink-0 whitespace-nowrap min-touch-target';
            }
        },

        // --- BENTO README DATA STORE & METHODS ---
        getStudentReadme(nisn) {
            const key = 'prespor_readme_' + nisn;
            const saved = localStorage.getItem(key);
            if (saved) {
                try { return JSON.parse(saved); } catch (e) { }
            }
            return {
                name: 'Ahmad Fauzan',
                headline: 'Web Technologies • Rekayasa Perangkat Lunak • Desain UI/UX',
                bio: 'Siswa aktif kejuruan. Membangun portofolio karya nyata dan mengikuti kejuaraan kompetensi dari utilitas desktop hingga antarmuka taktil modern.',
                skills: ['Web Technologies', 'PHP Native', 'MySQL', 'JavaScript', 'Tailwind CSS', 'UI/UX Design', 'Git & GitHub'],
                socials: {
                    github: 'https://github.com/fauzan-pplg',
                    linkedin: 'https://linkedin.com/in/ahmad-fauzan',
                    email: 'fauzan.siswa@gmail.com',
                    website: 'https://fauzan.dev'
                },
                quote: 'Membangun aplikasi bermanfaat untuk sekolah dan masyarakat melalui kode yang bersih, efisien, dan teruji.'
            };
        },

        saveStudentReadme(nisn, data) {
            const key = 'prespor_readme_' + nisn;
            localStorage.setItem(key, JSON.stringify(data));
        },

        renderReadmeBento() {
            const student = Session.get().user;
            if (!student) return;
            const data = this.getStudentReadme(student.nisn);

            // Val Name & Bio
            const valName = document.getElementById('bento-val-name');
            const valHeadline = document.getElementById('bento-val-headline');
            const valBio = document.getElementById('bento-val-bio');
            if (valName) valName.textContent = data.name;
            if (valHeadline) valHeadline.textContent = data.headline;
            if (valBio) valBio.textContent = data.bio;

            // Val Skills
            const skillsContainer = document.getElementById('bento-val-skills-list');
            if (skillsContainer) {
                const pastelStyles = [
                    'bg-[#E0F2FE] border-[#7DD3FC] text-[#0369A1]',
                    'bg-[#DCFCE7] border-[#86EFAC] text-[#166534]',
                    'bg-[#FFF275] border-[#FDE047] text-[#1E293B]',
                    'bg-[#FFE4EC] border-[#FF8DA1] text-[#9D174D]'
                ];
                skillsContainer.innerHTML = data.skills.map((skill, i) => `
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold border ${pastelStyles[i % pastelStyles.length]}">
                        ${escapeHtml(skill)}
                    </span>
                `).join('');
            }

            // Val Socials
            const socialsContainer = document.getElementById('bento-val-socials-list');
            if (socialsContainer) {
                socialsContainer.innerHTML = `
                    <div class="flex items-center gap-2 text-slate-700">
                        <span class="font-bold w-16 text-slate-500 text-[11px]">GitHub:</span>
                        <a href="${escapeHtml(data.socials.github || '#')}" target="_blank" rel="noopener noreferrer" class="font-mono text-blue-700 hover:underline truncate">${escapeHtml(data.socials.github || '-')}</a>
                    </div>
                    <div class="flex items-center gap-2 text-slate-700">
                        <span class="font-bold w-16 text-slate-500 text-[11px]">LinkedIn:</span>
                        <a href="${escapeHtml(data.socials.linkedin || '#')}" target="_blank" rel="noopener noreferrer" class="font-mono text-blue-700 hover:underline truncate">${escapeHtml(data.socials.linkedin || '-')}</a>
                    </div>
                    <div class="flex items-center gap-2 text-slate-700">
                        <span class="font-bold w-16 text-slate-500 text-[11px]">Email:</span>
                        <span class="font-mono text-slate-800 truncate">${escapeHtml(data.socials.email || '-')}</span>
                    </div>
                    <div class="flex items-center gap-2 text-slate-700">
                        <span class="font-bold w-16 text-slate-500 text-[11px]">Website:</span>
                        <a href="${escapeHtml(data.socials.website || '#')}" target="_blank" rel="noopener noreferrer" class="font-mono text-blue-700 hover:underline truncate">${escapeHtml(data.socials.website || '-')}</a>
                    </div>
                `;
            }

            // Val Quote
            const valQuote = document.getElementById('bento-val-quote');
            if (valQuote) valQuote.textContent = `“${data.quote}”`;
        },

        toggleBoxEdit(boxName) {
            const student = Session.get().user;
            if (!student) return;
            const data = this.getStudentReadme(student.nisn);

            const card = document.getElementById('bento-box-' + boxName);
            const view = document.getElementById('bento-' + boxName + '-view');
            const edit = document.getElementById('bento-' + boxName + '-edit');
            const btn = document.getElementById('btn-edit-box-' + boxName);

            if (!card || !view || !edit) return;

            const isEditing = !edit.classList.contains('hidden');
            if (isEditing) {
                edit.classList.add('hidden');
                view.classList.remove('hidden');
                card.classList.remove('bento-editing');
                if (btn) btn.textContent = 'Edit Box';
            } else {
                if (boxName === 'bio') {
                    const inpName = document.getElementById('input-bento-name');
                    const inpHead = document.getElementById('input-bento-headline');
                    const inpBio = document.getElementById('input-bento-bio');
                    if (inpName) inpName.value = data.name;
                    if (inpHead) inpHead.value = data.headline;
                    if (inpBio) inpBio.value = data.bio;
                } else if (boxName === 'skills') {
                    this.tempSkills = [...data.skills];
                    this.renderEditSkillChips();
                } else if (boxName === 'socials') {
                    const g = document.getElementById('input-bento-github');
                    const l = document.getElementById('input-bento-linkedin');
                    const e = document.getElementById('input-bento-email');
                    const w = document.getElementById('input-bento-website');
                    if (g) g.value = data.socials.github || '';
                    if (l) l.value = data.socials.linkedin || '';
                    if (e) e.value = data.socials.email || '';
                    if (w) w.value = data.socials.website || '';
                } else if (boxName === 'quote') {
                    const q = document.getElementById('input-bento-quote');
                    if (q) q.value = data.quote;
                }

                view.classList.add('hidden');
                edit.classList.remove('hidden');
                card.classList.add('bento-editing');
                if (btn) btn.textContent = 'Tutup';
            }
        },

        cancelBoxEdit(boxName) {
            const card = document.getElementById('bento-box-' + boxName);
            const view = document.getElementById('bento-' + boxName + '-view');
            const edit = document.getElementById('bento-' + boxName + '-edit');
            const btn = document.getElementById('btn-edit-box-' + boxName);

            if (edit) edit.classList.add('hidden');
            if (view) view.classList.remove('hidden');
            if (card) card.classList.remove('bento-editing');
            if (btn) btn.textContent = 'Edit';
        },

        // --- BENTO BOX VISIBILITY, ORDERING & DRAG-AND-DROP ---
        getActiveBentoBoxes() {
            const saved = localStorage.getItem('prespor_active_boxes');
            if (saved) {
                try {
                    const parsed = JSON.parse(saved);
                    if (Array.isArray(parsed) && parsed.length > 0) {
                        // Ensure both bio & capaian are preserved if array is corrupted or had leftover single element
                        if (parsed.length === 1 && parsed[0] === 'capaian') {
                            return ['bio', 'capaian'];
                        }
                        return parsed;
                    }
                } catch (e) { }
            }
            // Default: Only Bio/Nama & Capaian (Prestasi & Portofolio)
            return ['bio', 'capaian'];
        },

        saveActiveBentoBoxes(boxes) {
            localStorage.setItem('prespor_active_boxes', JSON.stringify(boxes));
        },

        getBentoOrder() {
            const saved = localStorage.getItem('prespor_bento_order');
            if (saved) {
                try {
                    const parsed = JSON.parse(saved);
                    if (Array.isArray(parsed) && parsed.length > 0) return parsed;
                } catch (e) { }
            }
            return ['bio', 'capaian', 'skills', 'socials', 'quote'];
        },

        saveBentoOrder(order) {
            localStorage.setItem('prespor_bento_order', JSON.stringify(order));
        },

        renderBentoBoxesVisibility() {
            const activeBoxes = this.getActiveBentoBoxes();
            const order = this.getBentoOrder();
            const gridContainer = document.getElementById('bento-grid-container');

            if (gridContainer) {
                // Reorder DOM nodes matching saved order
                order.forEach(boxId => {
                    const boxEl = document.getElementById('bento-box-' + boxId);
                    if (boxEl) {
                        gridContainer.appendChild(boxEl);
                    }
                });

                // Toggle visibility based on activeBoxes
                ['bio', 'capaian', 'skills', 'socials', 'quote'].forEach(boxId => {
                    const boxEl = document.getElementById('bento-box-' + boxId);
                    if (boxEl) {
                        if (activeBoxes.includes(boxId)) {
                            boxEl.classList.remove('hidden');
                        } else {
                            boxEl.classList.add('hidden');
                        }
                    }
                });

                // Dynamically adjust responsive column spans for visual balance
                const boxBio = document.getElementById('bento-box-bio');
                if (boxBio) {
                    if (activeBoxes.includes('skills')) {
                        boxBio.classList.remove('md:col-span-12');
                        boxBio.classList.add('md:col-span-7');
                    } else {
                        boxBio.classList.remove('md:col-span-7');
                        boxBio.classList.add('md:col-span-12');
                    }
                }

                const boxSocials = document.getElementById('bento-box-socials');
                const boxQuote = document.getElementById('bento-box-quote');
                if (boxSocials && boxQuote) {
                    if (activeBoxes.includes('socials') && activeBoxes.includes('quote')) {
                        boxSocials.classList.remove('md:col-span-12');
                        boxSocials.classList.add('md:col-span-5');
                        boxQuote.classList.remove('md:col-span-12');
                        boxQuote.classList.add('md:col-span-7');
                    } else {
                        if (boxSocials) {
                            boxSocials.classList.remove('md:col-span-5');
                            boxSocials.classList.add('md:col-span-12');
                        }
                        if (boxQuote) {
                            boxQuote.classList.remove('md:col-span-7');
                            boxQuote.classList.add('md:col-span-12');
                        }
                    }
                }
            }
        },

        openWorkspaceModal() {
            this.renderWorkspaceModalItems();
            const modal = document.getElementById('modal-workspace-menu');
            if (modal) {
                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }
        },

        closeWorkspaceModal() {
            const modal = document.getElementById('modal-workspace-menu');
            if (modal) {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        },

        toggleWorkspaceMenu() {
            this.openWorkspaceModal();
        },

        closeWorkspaceMenu() {
            this.closeWorkspaceModal();
        },

        renderWorkspaceModalItems() {
            const listEl = document.getElementById('workspace-modal-list');
            if (!listEl) return;

            const activeBoxes = this.getActiveBentoBoxes();
            const widgets = [
                {
                    id: 'bio',
                    name: 'Nama & Biografi Siswa',
                    desc: 'Headline bidang spesialisasi, nama lengkap, dan deskripsi ringkas profil Anda.',
                    color: 'bg-blue-600'
                },
                {
                    id: 'capaian',
                    name: 'Sorotan Capaian & Portofolio',
                    desc: 'Tabel gabungan prestasi kompetensi tervalidasi dan karya proyek mandiri.',
                    color: 'bg-slate-900'
                },
                {
                    id: 'skills',
                    name: 'Keahlian & Minat Teknologi',
                    desc: 'Tag keahlian seperti Web Technologies, PHP, MySQL, UI/UX Design, dan Git.',
                    color: 'bg-emerald-500'
                },
                {
                    id: 'socials',
                    name: 'Tautan Publik & Jejaring',
                    desc: 'Akses cepat ke profil GitHub, LinkedIn, email kontak, dan website portofolio.',
                    color: 'bg-amber-500'
                },
                {
                    id: 'quote',
                    name: 'Catatan & Motto Belajar',
                    desc: 'Kutipan motivasi, prinsip kerja berkarya, dan catatan etos belajar siswa.',
                    color: 'bg-purple-600'
                }
            ];

            listEl.innerHTML = widgets.map(widget => {
                const isActive = activeBoxes.includes(widget.id);
                return `
                    <div class="p-3.5 rounded-2xl border-2 ${isActive ? 'border-slate-300 bg-white' : 'border-dashed border-slate-200 bg-slate-50/70'} flex items-center justify-between gap-3 transition">
                        <div class="flex items-start gap-3 min-w-0">
                            <span class="w-3 h-3 rounded-full ${widget.color} mt-1 shrink-0"></span>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <h4 class="text-xs font-bold text-slate-900 truncate">${widget.name}</h4>
                                    ${isActive 
                                        ? '<span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>' 
                                        : '<span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">Tersembunyi</span>'}
                                </div>
                                <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-1">${widget.desc}</p>
                            </div>
                        </div>
                        <div class="shrink-0">
                            ${isActive 
                                ? `<button type="button" onclick="PresPorApp.toggleBentoBox('${widget.id}')" class="btn-tactile btn-tactile-white text-rose-600 hover:bg-rose-50 px-3 py-1.5 text-xs font-bold min-touch-target" title="Sembunyikan box ini">Sembunyikan</button>`
                                : `<button type="button" onclick="PresPorApp.toggleBentoBox('${widget.id}')" class="btn-tactile btn-tactile-dark px-3 py-1.5 text-xs font-bold min-touch-target" title="Tampilkan box ini">+ Tampilkan</button>`}
                        </div>
                    </div>
                `;
            }).join('');
        },

        toggleBentoBox(boxId) {
            let activeBoxes = this.getActiveBentoBoxes();
            if (activeBoxes.includes(boxId)) {
                if (activeBoxes.length <= 1) {
                    this.showToast('Minimal satu box profil harus tetap aktif.', 'error');
                    return;
                }
                activeBoxes = activeBoxes.filter(id => id !== boxId);
                this.saveActiveBentoBoxes(activeBoxes);
                this.renderBentoBoxesVisibility();
                this.renderWorkspaceModalItems();
                this.showToast('Box berhasil disembunyikan.', 'info');
            } else {
                activeBoxes.push(boxId);
                this.saveActiveBentoBoxes(activeBoxes);
                this.renderBentoBoxesVisibility();
                this.renderWorkspaceModalItems();
                this.showToast('Box berhasil ditampilkan ke dashboard.', 'success');
            }
        },

        deleteBentoBox(boxId) {
            this.toggleBentoBox(boxId);
        },

        addBentoBox(boxId) {
            const activeBoxes = this.getActiveBentoBoxes();
            if (!activeBoxes.includes(boxId)) {
                activeBoxes.push(boxId);
                this.saveActiveBentoBoxes(activeBoxes);
                this.renderBentoBoxesVisibility();
                this.renderWorkspaceModalItems();
                this.showToast('Box berhasil ditambahkan ke dashboard.', 'success');
            }
        },

        resetBentoLayout() {
            this.saveActiveBentoBoxes(['bio', 'capaian']);
            this.saveBentoOrder(['bio', 'capaian', 'skills', 'socials', 'quote']);
            this.renderBentoBoxesVisibility();
            this.renderWorkspaceModalItems();
            this.showToast('Tata letak di-reset ke default (Nama & Capaian).', 'info');
        },

        // --- NATIVE DRAG AND DROP HANDLERS ---
        onBoxDragStart(e, boxId) {
            this.draggedBoxId = boxId;
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', boxId);
            const card = document.getElementById('bento-box-' + boxId);
            if (card) {
                setTimeout(() => card.classList.add('is-dragging'), 0);
            }
        },

        onBoxDragOver(e, boxId) {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
            if (this.draggedBoxId && this.draggedBoxId !== boxId) {
                const card = document.getElementById('bento-box-' + boxId);
                if (card) card.classList.add('drag-over');
            }
        },

        onBoxDragLeave(e) {
            const target = e.currentTarget;
            if (target) target.classList.remove('drag-over');
        },

        onBoxDrop(e, targetBoxId) {
            e.preventDefault();
            const card = document.getElementById('bento-box-' + targetBoxId);
            if (card) card.classList.remove('drag-over');

            const sourceBoxId = this.draggedBoxId || e.dataTransfer.getData('text/plain');
            if (!sourceBoxId || sourceBoxId === targetBoxId) return;

            let order = this.getBentoOrder();
            const srcIndex = order.indexOf(sourceBoxId);
            const targetIndex = order.indexOf(targetBoxId);

            if (srcIndex !== -1 && targetIndex !== -1) {
                order.splice(srcIndex, 1);
                order.splice(targetIndex, 0, sourceBoxId);
                this.saveBentoOrder(order);
                this.renderBentoBoxesVisibility();
                this.showToast('Posisi box berhasil dipindahkan.', 'info');
            }
        },

        onBoxDragEnd(e) {
            document.querySelectorAll('.bento-card').forEach(c => {
                c.classList.remove('is-dragging');
                c.classList.remove('drag-over');
            });
            this.draggedBoxId = null;
        },

        saveBioBox() {
            const student = Session.get().user;
            if (!student) return;
            const data = this.getStudentReadme(student.nisn);
            const name = document.getElementById('input-bento-name')?.value.trim();
            const headline = document.getElementById('input-bento-headline')?.value.trim();
            const bio = document.getElementById('input-bento-bio')?.value.trim();

            if (name) data.name = name;
            if (headline) data.headline = headline;
            if (bio) data.bio = bio;

            this.saveStudentReadme(student.nisn, data);
            this.cancelBoxEdit('bio');
            this.renderReadmeBento();

            const cardName = document.getElementById('student-card-name');
            const cardReadmeHeading = document.getElementById('student-card-readme-heading');
            if (cardName && name) cardName.textContent = name;
            if (cardReadmeHeading && name) cardReadmeHeading.textContent = '@' + name;

            this.showToast('Box Biografi berhasil diperbarui.', 'success');
        },

        renderEditSkillChips() {
            const container = document.getElementById('bento-edit-skills-chips');
            if (!container) return;
            container.innerHTML = (this.tempSkills || []).map((s, idx) => `
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100 text-slate-800 border border-slate-300">
                    ${escapeHtml(s)}
                    <button type="button" onclick="PresPorApp.removeSkillChip(${idx})" class="text-slate-400 hover:text-rose-600 font-bold p-0.5" aria-label="Hapus skill ${escapeHtml(s)}">✕</button>
                </span>
            `).join('');
        },

        addSkillChip() {
            const input = document.getElementById('input-bento-new-skill');
            if (!input) return;
            const val = input.value.trim();
            if (!val) return;
            if (!this.tempSkills) this.tempSkills = [];
            this.tempSkills.push(val);
            input.value = '';
            this.renderEditSkillChips();
        },

        removeSkillChip(idx) {
            if (!this.tempSkills) return;
            this.tempSkills.splice(idx, 1);
            this.renderEditSkillChips();
        },

        saveSkillsBox() {
            const student = Session.get().user;
            if (!student) return;
            const data = this.getStudentReadme(student.nisn);
            if (this.tempSkills && this.tempSkills.length > 0) {
                data.skills = [...this.tempSkills];
            }
            this.saveStudentReadme(student.nisn, data);
            this.cancelBoxEdit('skills');
            this.renderReadmeBento();
            this.showToast('Box Keahlian berhasil disimpan.', 'success');
        },

        saveSocialsBox() {
            const student = Session.get().user;
            if (!student) return;
            const data = this.getStudentReadme(student.nisn);
            data.socials = {
                github: document.getElementById('input-bento-github')?.value.trim() || '',
                linkedin: document.getElementById('input-bento-linkedin')?.value.trim() || '',
                email: document.getElementById('input-bento-email')?.value.trim() || '',
                website: document.getElementById('input-bento-website')?.value.trim() || ''
            };
            this.saveStudentReadme(student.nisn, data);
            this.cancelBoxEdit('socials');
            this.renderReadmeBento();
            this.showToast('Box Tautan Publik berhasil disimpan.', 'success');
        },

        saveQuoteBox() {
            const student = Session.get().user;
            if (!student) return;
            const data = this.getStudentReadme(student.nisn);
            const q = document.getElementById('input-bento-quote')?.value.trim();
            if (q) data.quote = q;
            this.saveStudentReadme(student.nisn, data);
            this.cancelBoxEdit('quote');
            this.renderReadmeBento();
            this.showToast('Box Catatan & Motto berhasil disimpan.', 'success');
        },

        // --- PRESTASI & PORTOFOLIO LOGIC ---
        renderFeaturedWorks() {
            const student = Session.get().user;
            const db = Store.get();
            const myPrestasi = db.prestasi.filter(p => p.nisn === student.nisn);
            const myPorto = db.portofolio.filter(p => p.nisn === student.nisn);
            const featuredWorksRows = document.getElementById('student-featured-works-rows');
            if (!featuredWorksRows) return;

            const combined = [
                ...myPrestasi.map(p => ({
                    title: p.prestasi,
                    desc: `Bidang ${p.bidang || p.bidang_prestasi} (${p.tahun || p.tanggal || '2026'})`,
                    status: p.status === 'validated' ? 'Tervalidasi' : 'Menunggu Kurasi',
                    statusClass: p.status === 'validated' ? 'text-emerald-700 bg-emerald-50 border-emerald-200' : 'text-amber-700 bg-amber-50 border-amber-200'
                })),
                ...myPorto.map(p => ({
                    title: p.portofolio,
                    desc: `Artefak Karya (${p.tipe_bukti.toUpperCase()})`,
                    status: 'Terpublikasi',
                    statusClass: 'text-blue-700 bg-blue-50 border-blue-200'
                }))
            ];

            if (combined.length === 0) {
                featuredWorksRows.innerHTML = `
                    <tr>
                        <td colspan="3" class="py-4 text-center text-xs text-slate-500 italic">Belum ada data prestasi atau portofolio. Silakan ajukan melalui tab pengajuan prestasi.</td>
                    </tr>
                `;
            } else {
                featuredWorksRows.innerHTML = combined.slice(0, 5).map(item => `
                    <tr>
                        <td class="font-bold text-slate-900">${escapeHtml(item.title)}</td>
                        <td class="text-slate-600 text-xs">${escapeHtml(item.desc)}</td>
                        <td class="whitespace-nowrap">
                            <span class="inline-block px-2 py-0.5 rounded text-[11px] font-bold border ${item.statusClass}">
                                ${item.status}
                            </span>
                        </td>
                    </tr>
                `).join('');
            }
        },

        // Modal Add Prestasi Handlers
        openAddPrestasiModal() {
            const modal = document.getElementById('modal-add-prestasi');
            if (modal) modal.classList.remove('hidden');
        },

        closeAddPrestasiModal() {
            const modal = document.getElementById('modal-add-prestasi');
            if (modal) modal.classList.add('hidden');
        },

        handleModalPrestasiSubmit(e) {
            e.preventDefault();
            const form = e.target;
            const student = Session.get().user;
            const prestasiTitle = form.prestasi.value.trim();
            const bidang = form.bidang ? form.bidang.value : 'Teknologi';
            const tingkat = form.tingkat ? form.tingkat.value : 'Sekolah';
            const tahun = form.tahun ? form.tahun.value : '2026';
            let bukti = form.bukti_prestasi && form.bukti_prestasi.value ? form.bukti_prestasi.value.trim() : '';

            if (!bukti) {
                bukti = 'https://images.unsplash.com/photo-1579548122080-c35fd6820ecb?w=900&fit=crop';
            }

            const db = Store.get();
            const newPrestasi = {
                id_prestasi: Date.now(),
                nisn: student.nisn,
                nama: student.nama,
                kelas: student.kelas,
                pas_foto: student.pas_foto,
                prestasi: prestasiTitle,
                bidang: bidang,
                bidang_prestasi: bidang,
                tingkat: tingkat,
                tahun: tahun,
                bukti_prestasi: bukti,
                status: 'pending'
            };

            db.prestasi.unshift(newPrestasi);
            Store.save(db);

            form.reset();
            this.closeAddPrestasiModal();
            this.renderStudentPrestasiList();
            this.renderFeaturedWorks();
            this.showToast('Pengajuan prestasi berhasil dikirim. Menunggu kurasi admin.', 'success');
        },

        renderStudentPrestasiList() {
            const student = Session.get().user;
            const db = Store.get();
            const myPrestasi = db.prestasi.filter(p => p.nisn === student.nisn);
            const container = document.getElementById('student-prestasi-list');

            // Update KPI Counter
            const kpiTotal = document.getElementById('kpi-prestasi-total');
            const kpiValid = document.getElementById('kpi-prestasi-valid');
            const kpiPending = document.getElementById('kpi-prestasi-pending');

            const validCount = myPrestasi.filter(p => p.status === 'validated').length;
            const pendingCount = myPrestasi.filter(p => p.status !== 'validated').length;

            if (kpiTotal) kpiTotal.textContent = myPrestasi.length;
            if (kpiValid) kpiValid.textContent = validCount;
            if (kpiPending) kpiPending.textContent = pendingCount;

            if (!container) return;

            if (myPrestasi.length === 0) {
                container.innerHTML = `
                    <div class="py-12 px-4 text-center bg-white rounded-2xl border-2 border-dashed border-slate-300 space-y-2">
                        <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-400 mx-auto flex items-center justify-center font-bold text-xs">
                            #
                        </div>
                        <h4 class="text-xs font-black text-slate-800">Belum Ada Pengajuan Prestasi</h4>
                        <p class="text-[11px] text-slate-500 max-w-xs mx-auto">Klik tombol '+ Ajukan Prestasi Baru' untuk mendaftarkan sertifikat kejuaraan Anda.</p>
                    </div>
                `;
                return;
            }

            container.innerHTML = myPrestasi.map(p => `
                <div class="p-3.5 sm:p-4 rounded-2xl border-2 border-slate-200 bg-white hover:border-slate-300 transition flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xs">
                    <div class="space-y-1.5 min-w-0 flex-1">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-100 text-slate-700 border border-slate-200">
                                ${escapeHtml(p.bidang || p.bidang_prestasi)}
                            </span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-blue-50 text-blue-800 border border-blue-200">
                                Tingkat: ${escapeHtml(p.tingkat || 'Sekolah')}
                            </span>
                            <span class="text-[10px] text-slate-400 font-mono">
                                Tahun ${escapeHtml(p.tahun || p.tanggal || '2026')}
                            </span>
                        </div>
                        <h4 class="text-xs sm:text-sm font-black text-slate-900 leading-snug truncate" title="${escapeHtml(p.prestasi)}">
                            ${escapeHtml(p.prestasi)}
                        </h4>
                    </div>

                    <div class="flex items-center gap-2 shrink-0 self-start sm:self-center">
                        ${p.status === 'validated' 
                            ? '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-900 border border-emerald-300"><span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>Tervalidasi Resmi</span>'
                            : '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-300"><span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>Menunggu Kurasi</span>'
                        }
                        <button 
                            type="button" 
                            onclick="PresPorApp.openEvidence('${escapeHtml(p.prestasi)}', 'img', '${p.bukti_prestasi}')" 
                            class="btn-tactile btn-tactile-white px-3 py-1.5 text-xs font-bold min-touch-target"
                        >
                            Bukti Piagam
                        </button>
                    </div>
                </div>
            `).join('');
        },

        // Modal Add Portfolio Handlers
        openAddPortoModal() {
            const modal = document.getElementById('modal-add-porto');
            if (modal) modal.classList.remove('hidden');
        },

        closeAddPortoModal() {
            const modal = document.getElementById('modal-add-porto');
            if (modal) modal.classList.add('hidden');
        },

        handleModalPortoSubmit(e) {
            e.preventDefault();
            const form = e.target;
            const student = Session.get().user;
            const title = form.portofolio.value.trim();
            const kategori = form.kategori.value;
            const tipe = form.tipe_bukti.value;
            const bukti = form.bukti_portofolio.value.trim();
            const desc = form.deskripsi.value.trim();

            let thumbnail = 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&auto=format&fit=crop&q=80';
            if (tipe === 'img' && (bukti.startsWith('http://') || bukti.startsWith('https://'))) {
                thumbnail = bukti;
            } else if (kategori.includes('Desain')) {
                thumbnail = 'https://images.unsplash.com/photo-1626785774573-4b799315345d?w=800&auto=format&fit=crop&q=80';
            } else if (kategori.includes('Jaringan')) {
                thumbnail = 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?w=800&auto=format&fit=crop&q=80';
            } else if (kategori.includes('Bisnis') || kategori.includes('Keuangan')) {
                thumbnail = 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?w=800&auto=format&fit=crop&q=80';
            }

            const db = Store.get();
            const newPorto = {
                id_portofolio: Date.now(),
                nisn: student.nisn,
                nama: student.nama,
                kelas: student.kelas,
                pas_foto: student.pas_foto,
                portofolio: title,
                kategori: kategori,
                tipe_bukti: tipe,
                deskripsi: desc || 'Artefak karya yang dihasilkan sebagai bagian dari asesmen portofolio kejuruan.',
                bukti_portofolio: bukti,
                thumbnail: thumbnail,
                tanggal: '2026'
            };

            db.portofolio.unshift(newPorto);
            Store.save(db);

            form.reset();
            this.closeAddPortoModal();
            this.renderStudentPortofolioList();
            this.renderFeaturedWorks();
            this.showToast('Karya portofolio berhasil dipublikasikan ke direktori.', 'success');
        },

        renderStudentPortofolioList() {
            const student = Session.get().user;
            const db = Store.get();
            const myPorto = db.portofolio.filter(p => p.nisn === student.nisn);
            const container = document.getElementById('student-portofolio-list');
            const badge = document.getElementById('student-porto-count-badge');
            if (badge) badge.textContent = `${myPorto.length} Karya`;
            if (!container) return;

            if (myPorto.length === 0) {
                container.className = 'col-span-full';
                container.innerHTML = `
                    <div class="py-12 px-4 text-center bg-white rounded-2xl border-2 border-dashed border-slate-300 space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-800 border border-blue-200 mx-auto flex items-center justify-center font-bold text-sm">
                            📁
                        </div>
                        <h4 class="text-sm font-black text-slate-800">Belum Ada Karya Portofolio</h4>
                        <p class="text-xs text-slate-500 max-w-sm mx-auto">Publikasikan karya nyata Anda agar dapat dilihat di portal portofolio sekolah.</p>
                        <button type="button" onclick="PresPorApp.openAddPortoModal()" class="btn-tactile btn-tactile-dark px-4 py-2 text-xs font-bold inline-flex items-center gap-1.5 min-touch-target">
                            + Tambah Karya Pertama
                        </button>
                    </div>
                `;
                return;
            }

            container.className = 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4';
            container.innerHTML = myPorto.map(p => {
                const thumb = p.thumbnail || p.bukti_portofolio || 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&auto=format&fit=crop&q=80';
                return `
                    <div class="bento-card group flex flex-col justify-between p-4 space-y-3">
                        <!-- Media Thumbnail -->
                        <div class="w-full h-36 sm:h-40 rounded-xl overflow-hidden bg-slate-900 relative">
                            <img 
                                src="${thumb}" 
                                alt="${escapeHtml(p.portofolio)}" 
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                loading="lazy"
                            >
                        </div>

                        <!-- Info & Title -->
                        <div class="space-y-1.5 flex-1">
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <span class="inline-block px-2 py-0.5 rounded text-[9px] font-bold uppercase bg-blue-50 text-blue-800 border border-blue-200">
                                    ${escapeHtml(p.kategori || 'Portofolio')}
                                </span>
                                <span class="inline-block px-1.5 py-0.5 rounded text-[9px] font-mono font-bold uppercase bg-slate-100 text-slate-600">
                                    ${escapeHtml(p.tipe_bukti)}
                                </span>
                            </div>
                            <h3 class="text-xs sm:text-sm font-extrabold text-slate-900 leading-snug line-clamp-2 group-hover:text-blue-700 transition" title="${escapeHtml(p.portofolio)}">
                                ${escapeHtml(p.portofolio)}
                            </h3>
                        </div>

                        <!-- Action Bar -->
                        <div class="pt-2 border-t border-slate-100 flex items-center justify-between gap-1.5">
                            <button 
                                type="button" 
                                onclick="PresPorApp.openPortfolioDetail(${p.id_portofolio})" 
                                class="btn-tactile btn-tactile-dark px-2.5 py-1 text-xs font-bold min-touch-target"
                            >
                                Detail
                            </button>
                            <button 
                                type="button" 
                                onclick="PresPorApp.openEvidence('${escapeHtml(p.portofolio)}', '${escapeHtml(p.tipe_bukti)}', '${escapeHtml(p.bukti_portofolio)}')" 
                                class="btn-tactile btn-tactile-white px-2.5 py-1 text-xs font-bold min-touch-target"
                            >
                                Bukti
                            </button>
                            <button 
                                type="button" 
                                onclick="PresPorApp.deleteStudentPortofolio(${p.id_portofolio})" 
                                class="p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg transition min-touch-target ml-auto" 
                                title="Hapus Portofolio"
                                aria-label="Hapus portofolio"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </div>
                `;
            }).join('');
        },

        deleteStudentPortofolio(id) {
            if (!confirm('Apakah Anda yakin ingin menghapus dokumen portofolio ini?')) return;
            const db = Store.get();
            db.portofolio = db.portofolio.filter(p => p.id_portofolio !== id);
            Store.save(db);
            this.renderStudentPortofolioList();
            this.renderFeaturedWorks();
            this.showToast('Portofolio telah dihapus.', 'info');
        },

        // --- PAGE 6: ADMIN PANEL LOGIC ---
        renderAdminPage() {
            const sess = Session.get();
            if (sess.role !== 'admin' || !sess.user) {
                // If not logged in as admin, switch to admin demo
                const db = Store.get();
                const adminUser = db.users.find(u => u.role === 'admin') || db.users[4];
                Session.set('admin', adminUser);
                this.showToast('Masuk dalam mode simulasi Administrator (' + adminUser.nama + ')', 'info');
            }

            this.updateAdminKPI();
            this.renderAdminPrestasiTable();
            this.renderAdminSiswaTable();
            this.renderAdminBeritaList();

            // Default tab: kurasi
            const urlParams = new URLSearchParams(window.location.search);
            const tab = urlParams.get('tab') || 'kurasi';
            this.switchAdminTab(tab);
        },

        // --- Corporate Admin Drawer Management ---
        openDrawerSiswa(idUser) {
            const drawer = document.getElementById('admin-drawer-siswa');
            const backdrop = document.getElementById('admin-drawer-backdrop');
            const title = document.getElementById('admin-drawer-siswa-title');
            const submitBtn = document.getElementById('admin-drawer-siswa-submit');
            const form = document.getElementById('admin-form-siswa');

            if (!drawer || !backdrop || !form) return;

            form.reset();

            if (idUser) {
                const db = Store.get();
                const student = db.users.find(u => u.id_user === Number(idUser));
                if (student) {
                    if (title) title.textContent = 'Edit Data Siswa: ' + student.nama;
                    if (submitBtn) submitBtn.textContent = 'Perbarui Data Siswa';

                    document.getElementById('admin-siswa-id').value = student.id_user;
                    document.getElementById('admin-siswa-nisn').value = student.nisn;
                    document.getElementById('admin-siswa-nama').value = student.nama;
                    document.getElementById('admin-siswa-kelas').value = student.kelas;
                    document.getElementById('admin-siswa-gmail').value = student.gmail;
                    document.getElementById('admin-siswa-alamat').value = student.alamat || '';
                    document.getElementById('admin-siswa-foto').value = student.pas_foto || '';
                    document.getElementById('admin-siswa-password').value = '';
                }
            } else {
                if (title) title.textContent = 'Tambah Siswa Baru';
                if (submitBtn) submitBtn.textContent = 'Simpan Data Siswa';
                document.getElementById('admin-siswa-id').value = '';
            }

            backdrop.classList.add('backdrop-active');
            drawer.classList.add('drawer-open');
        },

        closeDrawerSiswa() {
            const drawer = document.getElementById('admin-drawer-siswa');
            const backdrop = document.getElementById('admin-drawer-backdrop');
            const form = document.getElementById('admin-form-siswa');
            if (drawer) drawer.classList.remove('drawer-open');

            const drawerBerita = document.getElementById('admin-drawer-berita');
            if (backdrop && (!drawerBerita || !drawerBerita.classList.contains('drawer-open'))) {
                backdrop.classList.remove('backdrop-active');
            }
            if (form) form.reset();
        },

        openDrawerBerita() {
            const drawer = document.getElementById('admin-drawer-berita');
            const backdrop = document.getElementById('admin-drawer-backdrop');
            const form = document.getElementById('admin-form-berita');

            if (!drawer || !backdrop) return;
            if (form) form.reset();

            backdrop.classList.add('backdrop-active');
            drawer.classList.add('drawer-open');
        },

        closeDrawerBerita() {
            const drawer = document.getElementById('admin-drawer-berita');
            const backdrop = document.getElementById('admin-drawer-backdrop');
            const form = document.getElementById('admin-form-berita');
            if (drawer) drawer.classList.remove('drawer-open');

            const drawerSiswa = document.getElementById('admin-drawer-siswa');
            if (backdrop && (!drawerSiswa || !drawerSiswa.classList.contains('drawer-open'))) {
                backdrop.classList.remove('backdrop-active');
            }
            if (form) form.reset();
        },

        closeAllAdminDrawers() {
            this.closeDrawerSiswa();
            this.closeDrawerBerita();
        },

        switchAdminTab(tabName) {
            const tabKurasi = document.getElementById('admin-tab-kurasi');
            const tabSiswa = document.getElementById('admin-tab-siswa');
            const tabBerita = document.getElementById('admin-tab-berita');

            const btnKurasi = document.getElementById('btn-admin-kurasi');
            const btnSiswa = document.getElementById('btn-admin-siswa');
            const btnBerita = document.getElementById('btn-admin-berita');

            [tabKurasi, tabSiswa, tabBerita].forEach(t => t?.classList.add('hidden'));
            [btnKurasi, btnSiswa, btnBerita].forEach(b => {
                if (b) {
                    b.className = 'px-4 py-2.5 text-xs font-bold rounded-xl transition flex items-center gap-2 shrink-0 text-slate-600 hover:text-slate-900 hover:bg-slate-100';
                }
            });

            if (tabName === 'kurasi') {
                tabKurasi?.classList.remove('hidden');
                if (btnKurasi) btnKurasi.className = 'px-4 py-2.5 text-xs font-bold rounded-xl transition flex items-center gap-2 shrink-0 bg-slate-900 text-white';
            } else if (tabName === 'siswa') {
                tabSiswa?.classList.remove('hidden');
                if (btnSiswa) btnSiswa.className = 'px-4 py-2.5 text-xs font-bold rounded-xl transition flex items-center gap-2 shrink-0 bg-slate-900 text-white';
            } else if (tabName === 'berita') {
                tabBerita?.classList.remove('hidden');
                if (btnBerita) btnBerita.className = 'px-4 py-2.5 text-xs font-bold rounded-xl transition flex items-center gap-2 shrink-0 bg-slate-900 text-white';
            }
        },

        updateAdminKPI() {
            const db = Store.get();
            const pendingCount = db.prestasi.filter(p => p.status === 'pending').length;
            const totalSiswa = db.users.filter(u => u.role === 'user').length;
            const totalPrestasi = db.prestasi.length;
            const totalBerita = db.berita.length;

            const elPending = document.getElementById('admin-kpi-pending');
            const elSiswa = document.getElementById('admin-kpi-siswa');
            const elPrestasi = document.getElementById('admin-kpi-prestasi');
            const elBerita = document.getElementById('admin-kpi-berita');

            if (elPending) elPending.textContent = pendingCount;
            if (elSiswa) elSiswa.textContent = totalSiswa;
            if (elPrestasi) elPrestasi.textContent = totalPrestasi;
            if (elBerita) elBerita.textContent = totalBerita;

            // Badges in Sub-Nav Pills
            const badgeKurasi = document.getElementById('admin-badge-kurasi-pending');
            const badgeSiswa = document.getElementById('admin-badge-siswa-count');
            const badgeBerita = document.getElementById('admin-badge-berita-count');

            if (badgeKurasi) badgeKurasi.textContent = pendingCount;
            if (badgeSiswa) badgeSiswa.textContent = totalSiswa;
            if (badgeBerita) badgeBerita.textContent = totalBerita;
        },

        // Admin: Kurasi Prestasi with Live Filter & Search
        renderAdminPrestasiTable() {
            const db = Store.get();
            const statusFilter = document.getElementById('admin-filter-status')?.value || 'semua';
            const searchQuery = (document.getElementById('admin-search-prestasi')?.value || '').trim().toLowerCase();
            let list = [...db.prestasi];

            if (statusFilter !== 'semua') {
                list = list.filter(p => p.status === statusFilter);
            }

            if (searchQuery) {
                list = list.filter(p => 
                    (p.nama && p.nama.toLowerCase().includes(searchQuery)) ||
                    (p.nisn && p.nisn.toLowerCase().includes(searchQuery)) ||
                    (p.prestasi && p.prestasi.toLowerCase().includes(searchQuery)) ||
                    (p.bidang_prestasi && p.bidang_prestasi.toLowerCase().includes(searchQuery))
                );
            }

            const countEl = document.getElementById('admin-prestasi-count');
            if (countEl) countEl.textContent = list.length;

            const tbody = document.getElementById('admin-prestasi-tbody');
            if (!tbody) return;

            if (list.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="text-center py-10 text-slate-500 text-xs">
                            <div class="space-y-1">
                                <div class="font-bold text-slate-700">Tidak ada data kurasi prestasi yang cocok.</div>
                                <div class="text-[11px] text-slate-400">Silakan sesuaikan kata kunci pencarian atau filter status.</div>
                            </div>
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = list.map(p => `
                <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="font-mono text-xs font-bold text-slate-600">#${p.id_prestasi}</td>
                    <td>
                        <div class="flex items-center gap-2.5">
                            <img src="${p.pas_foto}" alt="${p.nama}" class="w-8 h-8 rounded-full object-cover border border-slate-200 shrink-0">
                            <div>
                                <div class="font-bold text-xs text-slate-900">${escapeHtml(p.nama)}</div>
                                <div class="text-[11px] font-mono text-slate-500">${escapeHtml(p.nisn)} &bull; ${escapeHtml(p.kelas)}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="text-xs font-bold text-slate-900">${escapeHtml(p.prestasi)}</div>
                        <span class="inline-block px-2 py-0.5 rounded text-[10px] bg-slate-100 text-slate-600 font-semibold mt-0.5">Bidang: ${escapeHtml(p.bidang_prestasi)}</span>
                    </td>
                    <td>
                        <button 
                            type="button" 
                            onclick="PresPorApp.openEvidence('${escapeHtml(p.prestasi)}', 'img', '${p.bukti_prestasi}')" 
                            class="px-2.5 py-1 text-xs font-bold bg-white border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-100 transition shadow-2xs"
                        >
                            Pratinjau Bukti
                        </button>
                    </td>
                    <td>
                        ${p.status === 'validated'
                            ? '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Tervalidasi</span>'
                            : '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Menunggu</span>'
                        }
                    </td>
                    <td class="text-right">
                        <div class="inline-flex items-center gap-1.5">
                            ${p.status !== 'validated' ? `
                                <button 
                                    type="button" 
                                    onclick="PresPorApp.adminUpdatePrestasiStatus(${p.id_prestasi}, 'validated')" 
                                    class="px-2.5 py-1 text-xs font-extrabold text-white bg-emerald-700 rounded-lg hover:bg-emerald-600 transition shadow-2xs"
                                >
                                    Validasi (ACC)
                                </button>
                            ` : ''}
                            <button 
                                type="button" 
                                onclick="PresPorApp.adminDeletePrestasi(${p.id_prestasi})" 
                                class="px-2.5 py-1 text-xs font-bold text-rose-600 hover:bg-rose-50 rounded-lg border border-rose-200 transition"
                            >
                                Hapus
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        },

        adminUpdatePrestasiStatus(id, newStatus) {
            const db = Store.get();
            const item = db.prestasi.find(p => p.id_prestasi === id);
            if (!item) return;

            item.status = newStatus;
            Store.save(db);

            this.updateAdminKPI();
            this.renderAdminPrestasiTable();
            this.showToast('Prestasi siswa #' + id + ' berhasil divalidasi dan kini tayang di direktori publik.', 'success');
        },

        adminDeletePrestasi(id) {
            if (!confirm('Apakah Anda yakin ingin menghapus data prestasi ini secara permanen?')) return;
            const db = Store.get();
            db.prestasi = db.prestasi.filter(p => p.id_prestasi !== id);
            Store.save(db);

            this.updateAdminKPI();
            this.renderAdminPrestasiTable();
            this.showToast('Data prestasi #' + id + ' telah dihapus.', 'info');
        },

        // Admin: Master Data Siswa CRUD (Live Filter & Drawer Edit)
        renderAdminSiswaTable() {
            const db = Store.get();
            const searchQuery = (document.getElementById('admin-search-siswa')?.value || '').trim().toLowerCase();
            let students = db.users.filter(u => u.role === 'user');

            if (searchQuery) {
                students = students.filter(s => 
                    (s.nama && s.nama.toLowerCase().includes(searchQuery)) ||
                    (s.nisn && s.nisn.toLowerCase().includes(searchQuery)) ||
                    (s.kelas && s.kelas.toLowerCase().includes(searchQuery)) ||
                    (s.gmail && s.gmail.toLowerCase().includes(searchQuery))
                );
            }

            const countEl = document.getElementById('admin-siswa-count');
            if (countEl) countEl.textContent = students.length;

            const tbody = document.getElementById('admin-siswa-tbody');
            if (!tbody) return;

            if (students.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="text-center py-10 text-slate-500 text-xs">
                            <div class="space-y-1">
                                <div class="font-bold text-slate-700">Tidak ada data siswa ditemukan.</div>
                                <div class="text-[11px] text-slate-400">Silakan periksa kata kunci pencarian atau tambah siswa baru.</div>
                            </div>
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = students.map(s => `
                <tr class="hover:bg-slate-50/80 transition-colors">
                    <td>
                        <div class="flex items-center gap-2.5">
                            <img src="${s.pas_foto}" alt="${s.nama}" class="w-8 h-8 rounded-full object-cover border border-slate-200 shrink-0">
                            <div>
                                <div class="font-bold text-xs text-slate-900">${escapeHtml(s.nama)}</div>
                                <div class="text-[11px] text-slate-500">${escapeHtml(s.gmail)}</div>
                            </div>
                        </div>
                    </td>
                    <td class="font-mono text-xs font-bold text-slate-800">${escapeHtml(s.nisn)}</td>
                    <td class="text-xs font-semibold text-slate-800">${escapeHtml(s.kelas)}</td>
                    <td class="text-xs text-slate-600 font-mono">${escapeHtml(s.gmail)}</td>
                    <td class="text-xs text-slate-600 max-w-xs truncate" title="${escapeHtml(s.alamat)}">${escapeHtml(s.alamat || '-')}</td>
                    <td class="text-right">
                        <div class="inline-flex items-center gap-1.5">
                            <button 
                                type="button" 
                                onclick="PresPorApp.openDrawerSiswa(${s.id_user})" 
                                class="px-2.5 py-1 text-xs font-bold text-blue-700 hover:bg-blue-50 rounded-lg border border-blue-200 transition"
                            >
                                Edit
                            </button>
                            <button 
                                type="button" 
                                onclick="PresPorApp.searchNISN('${s.nisn}')" 
                                class="px-2 py-1 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition"
                            >
                                Kartu
                            </button>
                            <button 
                                type="button" 
                                onclick="PresPorApp.adminDeleteSiswa(${s.id_user})" 
                                class="px-2 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50 rounded-lg border border-rose-200 transition"
                            >
                                Hapus
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        },

        handleAdminSaveSiswa(e) {
            e.preventDefault();
            const form = e.target;
            const idUser = form.id_user.value ? Number(form.id_user.value) : null;
            const nisn = form.nisn.value.trim();
            const nama = form.nama.value.trim();
            const kelas = form.kelas.value.trim();
            const alamat = form.alamat.value.trim();
            const gmail = form.gmail.value.trim();
            const password = form.password.value.trim();
            let pas_foto = form.pas_foto.value.trim();

            if (!pas_foto) {
                pas_foto = 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=240&h=240&fit=crop&crop=faces';
            }

            const db = Store.get();

            if (idUser) {
                // Update mode
                const existing = db.users.find(u => u.id_user === idUser);
                if (!existing) {
                    this.showToast('Data siswa tidak ditemukan.', 'error');
                    return;
                }

                // Check NISN conflict with other users
                if (db.users.some(u => u.nisn === nisn && u.id_user !== idUser)) {
                    this.showToast('NISN sudah digunakan oleh siswa lain.', 'error');
                    return;
                }

                existing.nisn = nisn;
                existing.nama = nama;
                existing.kelas = kelas;
                existing.alamat = alamat;
                existing.gmail = gmail;
                if (pas_foto) existing.pas_foto = pas_foto;
                if (password) existing.password = password;

                Store.save(db);
                this.closeDrawerSiswa();
                this.updateAdminKPI();
                this.renderAdminSiswaTable();
                this.showToast('Data siswa ' + nama + ' berhasil diperbarui.', 'success');
            } else {
                // Create mode
                if (db.users.some(u => u.nisn === nisn)) {
                    this.showToast('NISN sudah terdaftar.', 'error');
                    return;
                }

                const newSiswa = {
                    id_user: Date.now(),
                    nisn,
                    nama,
                    kelas,
                    alamat,
                    gmail,
                    pas_foto,
                    password: password || 'siswa123',
                    role: 'user'
                };

                db.users.push(newSiswa);
                Store.save(db);

                this.closeDrawerSiswa();
                this.updateAdminKPI();
                this.renderAdminSiswaTable();
                this.showToast('Data siswa baru berhasil ditambahkan.', 'success');
            }
        },

        // Alias for backwards compatibility if needed
        handleAdminAddSiswa(e) {
            this.handleAdminSaveSiswa(e);
        },

        adminDeleteSiswa(id) {
            if (!confirm('Apakah Anda yakin ingin menghapus data siswa ini?')) return;
            const db = Store.get();
            db.users = db.users.filter(u => u.id_user !== id);
            Store.save(db);

            this.updateAdminKPI();
            this.renderAdminSiswaTable();
            this.showToast('Data siswa berhasil dihapus.', 'info');
        },

        // Admin: Berita & Pengumuman (Live Filter & Drawer Publishing)
        renderAdminBeritaList() {
            const db = Store.get();
            const searchQuery = (document.getElementById('admin-search-berita')?.value || '').trim().toLowerCase();
            const container = document.getElementById('admin-berita-list');
            if (!container) return;

            let list = [...db.berita];
            if (searchQuery) {
                list = list.filter(b => 
                    (b.judul && b.judul.toLowerCase().includes(searchQuery)) ||
                    (b.kategori && b.kategori.toLowerCase().includes(searchQuery)) ||
                    (b.ringkasan && b.ringkasan.toLowerCase().includes(searchQuery)) ||
                    (b.isi && b.isi.toLowerCase().includes(searchQuery))
                );
            }

            const countEl = document.getElementById('admin-berita-count');
            if (countEl) countEl.textContent = list.length;

            if (list.length === 0) {
                container.innerHTML = `
                    <div class="py-10 text-center text-xs text-slate-500 space-y-1">
                        <div class="font-bold text-slate-700">Tidak ada warta atau pengumuman yang cocok.</div>
                        <div class="text-[11px] text-slate-400">Silakan gunakan tombol '+ Terbitkan Warta Baru' untuk membuat rilis baru.</div>
                    </div>
                `;
                return;
            }

            container.innerHTML = list.map(b => `
                <div class="p-4 rounded-xl border border-slate-200 bg-white hover:border-slate-300 transition-colors flex items-start justify-between gap-4">
                    <div class="space-y-1.5 flex-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700">${escapeHtml(b.kategori)}</span>
                            <span class="text-[11px] font-mono text-slate-400">${escapeHtml(b.tanggal)}</span>
                            ${b.trending ? '<span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">Trending</span>' : ''}
                        </div>
                        <h4 class="text-sm font-bold text-slate-900">${escapeHtml(b.judul)}</h4>
                        <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">${escapeHtml(b.isi || b.ringkasan)}</p>
                    </div>
                    <button 
                        type="button" 
                        onclick="PresPorApp.adminDeleteBerita(${b.id_berita})" 
                        class="shrink-0 p-2 text-rose-600 hover:bg-rose-50 rounded-lg border border-rose-200 transition" 
                        title="Hapus Warta"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </div>
            `).join('');
        },

        handleAdminSaveBerita(e) {
            e.preventDefault();
            const form = e.target;
            const judul = form.judul.value.trim();
            const kategori = form.kategori.value;
            const isi = form.isi ? form.isi.value.trim() : (form.ringkasan ? form.ringkasan.value.trim() : '');
            const trending = form.trending ? form.trending.checked : false;

            const now = new Date();
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            const tanggalStr = now.getDate() + ' ' + months[now.getMonth()] + ' ' + now.getFullYear();

            const db = Store.get();
            const newBerita = {
                id_berita: Date.now(),
                judul,
                kategori,
                isi,
                ringkasan: isi,
                tanggal: tanggalStr,
                trending
            };

            db.berita.unshift(newBerita);
            Store.save(db);

            this.closeDrawerBerita();
            this.updateAdminKPI();
            this.renderAdminBeritaList();
            this.showToast('Rilis berita kesiswaan berhasil dipublikasikan ke Beranda.', 'success');
        },

        // Alias for backwards compatibility if needed
        handleAdminAddBerita(e) {
            this.handleAdminSaveBerita(e);
        },

        adminDeleteBerita(id) {
            if (!confirm('Apakah Anda yakin ingin menghapus berita ini?')) return;
            const db = Store.get();
            db.berita = db.berita.filter(b => b.id_berita !== id);
            Store.save(db);

            this.updateAdminKPI();
            this.renderAdminBeritaList();
            this.showToast('Berita telah dihapus.', 'info');
        }
    };

    // Safe HTML Escaping
    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    // Auto-init on DOMContentLoaded
    document.addEventListener('DOMContentLoaded', () => {
        window.PresPorApp.init();
    });

})();

