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
                kelas: 'XII',
                jurusan: 'PPLG',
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
                kelas: 'XI',
                jurusan: 'DKV',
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
                kelas: 'XII',
                jurusan: 'TJKT',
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
                kelas: 'X',
                jurusan: 'AKL',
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
                kelas: 'Admin',
                jurusan: 'Kurikulum',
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
                kelas: 'XII',
                jurusan: 'PPLG',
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
                kelas: 'XI',
                jurusan: 'DKV',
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
                kelas: 'XII',
                jurusan: 'TJKT',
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
                kelas: 'X',
                jurusan: 'AKL',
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
                kelas: 'XII',
                jurusan: 'PPLG',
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
                kelas: 'XI',
                jurusan: 'DKV',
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
                kelas: 'XII',
                jurusan: 'TJKT',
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
                kelas: 'XII',
                jurusan: 'PPLG',
                pas_foto: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=240&h=240&fit=crop&crop=faces',
                portofolio: 'PresPor: Sistem Portal Portofolio & Prestasi Siswa Terpadu Berbasis Web',
                tipe_bukti: 'link',
                bukti_portofolio: 'https://github.com/smkn1/prespor-app'
            },
            {
                id_portofolio: 2,
                nisn: '0071928422',
                nama: 'Siti Rahmawati',
                kelas: 'XI',
                jurusan: 'DKV',
                pas_foto: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?w=240&h=240&fit=crop&crop=faces',
                portofolio: 'Identitas Visual & Maskot Resmi Pameran Seni Pelajar 2024',
                tipe_bukti: 'img',
                bukti_portofolio: 'https://images.unsplash.com/photo-1626785774573-4b799315345d?w=900&fit=crop'
            },
            {
                id_portofolio: 3,
                nisn: '0054391209',
                nama: 'Budi Santoso',
                kelas: 'XII',
                jurusan: 'TJKT',
                pas_foto: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=240&h=240&fit=crop&crop=faces',
                portofolio: 'Perancangan Topologi Jaringan Fiber Optic Kampus Sekolah 3 Gedung',
                tipe_bukti: 'screenshot',
                bukti_portofolio: 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?w=900&fit=crop'
            },
            {
                id_portofolio: 4,
                nisn: '0089123456',
                nama: 'Dewi Lestari',
                kelas: 'X',
                jurusan: 'AKL',
                pas_foto: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=240&h=240&fit=crop&crop=faces',
                portofolio: 'Kertas Kerja & Laporan Audit Keuangan Koperasi Sekolah Periode 2024',
                tipe_bukti: 'text',
                bukti_portofolio: 'Penyusunan laporan neraca lajur, jurnal penyesuaian, dan rekonsiliasi bank unit koperasi sekolah menggunakan aplikasi akuntansi digital terverifikasi.'
            }
        ],
        berita: [
            {
                id_berita: 1,
                judul: 'Siswa SMK Negeri 1 Meraih Juara 1 LKS Bidang Web Technologies',
                kategori: 'Prestasi Siswa',
                ringkasan: 'Perwakilan siswa jurusan PPLG berhasil mengharumkan nama sekolah dengan meraih podium tertinggi pada Lomba Kompetensi Siswa tingkat Provinsi Jawa Barat.',
                tanggal: '28 Oktober 2024',
                trending: true
            },
            {
                id_berita: 2,
                judul: 'Sosialisasi Verifikasi Berkas Portofolio dan Prestasi Semester Ganjil',
                kategori: 'Pengumuman Resmi',
                ringkasan: 'Biro Kesiswaan mengumumkan jadwal kurasi karya portofolio siswa kelas X, XI, dan XII sebagai prasyarat transkrip rekam jejak kompetensi.',
                tanggal: '24 Oktober 2024',
                trending: true
            },
            {
                id_berita: 3,
                judul: 'Sekolah Menjalin Kemitraan Strategis Pengujian Portofolio dengan Industri Mitra',
                kategori: 'Kemitraan Industri',
                ringkasan: 'Tiga perusahaan mitra teknologi resmi menandatangani kerja sama validasi portofolio siswa jurusan PPLG dan TJKT untuk jalur rekrutmen kerja cepat.',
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
                    window.location.href = 'login.html';
                    return;
                }
                this.renderDashboardPage();
            } else if (page === 'admin') {
                if (newRole !== 'admin') {
                    window.location.href = 'login.html';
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
                    roleHtml += '<a href="admin.html" class="px-3.5 py-2 rounded-full font-bold text-blue-900 bg-blue-100 border border-blue-200 transition">Panel Admin</a>';
                }
                navRoleLinks.innerHTML = roleHtml;
            }

            // Update Mobile Nav Links
            if (mobileRoleLinks) {
                let mRoleHtml = '';
                if (sess.role === 'admin') {
                    mRoleHtml += '<a href="admin.html" class="block px-3.5 py-2.5 rounded-xl font-bold text-blue-900 bg-blue-100">Panel Admin</a>';
                }
                mobileRoleLinks.innerHTML = mRoleHtml;
            }

            // Update Auth Button / Clickable User Profile
            if (navAuth) {
                if (sess.role === 'guest' || !sess.user) {
                    navAuth.innerHTML = `
                        <a href="login.html" class="btn-tactile btn-tactile-dark px-4 py-2 text-xs">
                            Masuk
                        </a>
                    `;
                } else {
                    const u = sess.user;
                    const destination = u.role === 'admin' ? 'admin.html' : 'dashboard.html';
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
                        <a href="login.html" class="btn-tactile btn-tactile-dark block w-full py-2.5 text-center text-xs">
                            Masuk / Registrasi Akun
                        </a>
                    `;
                } else {
                    const u = sess.user;
                    const destination = u.role === 'admin' ? 'admin.html' : 'dashboard.html';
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
                                    <span>Kelas ${escapeHtml(student.kelas)} ${escapeHtml(student.jurusan)}</span>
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
                                            Siswa aktif jurusan ${escapeHtml(student.jurusan)} SMK Negeri 1. Berfokus pada pengembangan portofolio mandiri dan keikutsertaan kompetisi kesiswaan.
                                        </p>
                                        <div class="pt-1 text-[11px] font-mono text-slate-500 font-bold uppercase tracking-wider">
                                            BIDANG UTAMA | ${escapeHtml(student.jurusan)} &bull; Portofolio Digital &bull; Prestasi Terverifikasi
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

        setupEscapeListener() {
            window.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    this.closeNISNModal();
                    this.closeEvidenceModal();
                    this.closeActionModal();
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

            // Render clean Excel spreadsheet format without capsules
            listContainer.innerHTML = `
                <div class="overflow-x-auto w-full rounded-2xl border-2 border-slate-300 bg-white shadow-xs">
                    <table class="table-excel">
                        <thead>
                            <tr>
                                <th class="w-32 whitespace-nowrap">Tanggal</th>
                                <th class="whitespace-nowrap">Nama Siswa</th>
                                <th class="whitespace-nowrap">Kelas / Jurusan</th>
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
                                    <td class="text-slate-600 font-medium whitespace-nowrap">${escapeHtml(p.kelas)} ${escapeHtml(p.jurusan)}</td>
                                    <td class="whitespace-nowrap">
                                        <span class="inline-block px-2 py-0.5 rounded text-[11px] font-bold bg-[#E0F2FE] text-[#0369A1] border border-[#7DD3FC]">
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
                    <div class="text-xs font-bold text-slate-500 font-mono">
                        Menampilkan ${startIndex + 1}-${endIndex} dari ${totalItems} data prestasi
                    </div>
                    <div class="flex items-center gap-1.5">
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
                                <span>Kelas ${escapeHtml(item.kelas)} ${escapeHtml(item.jurusan)}</span>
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
            const jurusan = document.getElementById('filter-jurusan')?.value || 'semua';
            const bidang = document.getElementById('filter-bidang')?.value || 'semua';

            // Filter active status & indicator
            const isFilterActive = (kelas !== 'semua' || jurusan !== 'semua' || bidang !== 'semua');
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
            if (jurusan !== 'semua') {
                results = results.filter(p => p.jurusan === jurusan);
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

            // RENDER: EXCEL SPREADSHEET TABLE ONLY (Simple like Landing Page)
            container.innerHTML = `
                <div class="overflow-x-auto w-full rounded-2xl border-2 border-slate-300 bg-white shadow-xs">
                    <table class="table-excel">
                        <thead>
                            <tr>
                                <th class="w-32 whitespace-nowrap">Tanggal</th>
                                <th class="whitespace-nowrap">Nama Siswa</th>
                                <th class="whitespace-nowrap">Kelas / Jurusan</th>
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
                                    <td class="text-slate-600 font-medium whitespace-nowrap">${escapeHtml(p.kelas)} ${escapeHtml(p.jurusan)}</td>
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
            const jurusan = document.getElementById('filter-jurusan');
            const bidang = document.getElementById('filter-bidang');
            const clearBtn = document.getElementById('clear-search-btn');
            if (search) search.value = '';
            if (clearBtn) clearBtn.classList.add('hidden');
            if (kelas) kelas.value = 'semua';
            if (jurusan) jurusan.value = 'semua';
            if (bidang) bidang.value = 'semua';
            this.prestasiPage = 1;
            this.filterPrestasi(true);
        },

        // Trigger "+ Ajukan Prestasi" from Prestasi page
        handleAjukanPrestasiClick() {
            const sess = Session.get();
            if (sess.role !== 'user' || !sess.user) {
                this.showToast('Silakan login terlebih dahulu sebagai Siswa untuk mengajukan prestasi.', 'error');
                setTimeout(() => { window.location.href = 'login.html'; }, 1000);
                return;
            }
            window.location.href = 'dashboard.html?tab=prestasi';
        },

        // --- PAGE 3: PORTOFOLIO PUBLIK LOGIC ---
        renderPortofolioPage() {
            this.filterPortofolio();
        },

        filterPortofolio() {
            const db = Store.get();
            const keyword = (document.getElementById('porto-filter-search')?.value || '').toLowerCase().trim();
            const kelas = document.getElementById('porto-filter-kelas')?.value || 'semua';
            const jurusan = document.getElementById('porto-filter-jurusan')?.value || 'semua';
            const tipe = document.getElementById('porto-filter-tipe')?.value || 'semua';

            let results = [...db.portofolio];

            if (kelas !== 'semua') results = results.filter(p => p.kelas === kelas);
            if (jurusan !== 'semua') results = results.filter(p => p.jurusan === jurusan);
            if (tipe !== 'semua') results = results.filter(p => p.tipe_bukti === tipe);
            if (keyword) {
                results = results.filter(p => 
                    p.portofolio.toLowerCase().includes(keyword) ||
                    p.nama.toLowerCase().includes(keyword) ||
                    p.nisn.includes(keyword)
                );
            }

            const countEl = document.getElementById('porto-count-badge');
            if (countEl) countEl.textContent = results.length + ' Portofolio Terdaftar';

            const container = document.getElementById('porto-grid-container');
            if (!container) return;

            if (results.length === 0) {
                container.innerHTML = `
                    <div class="col-span-full py-16 text-center bg-white rounded-xl border border-slate-200">
                        <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 mx-auto flex items-center justify-center mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </div>
                        <h4 class="text-sm font-bold text-slate-800">Tidak Ada Portofolio yang Sesuai</h4>
                        <p class="text-xs text-slate-500 max-w-sm mx-auto mt-1">Gunakan kata kunci lain atau ubah filter tipe berkas karya.</p>
                    </div>
                `;
                return;
            }

            container.innerHTML = results.map(p => `
                <div class="bg-white rounded-xl border border-slate-200 shadow-xs hover:border-slate-300 transition flex flex-col justify-between overflow-hidden">
                    <div class="p-5 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-mono font-bold uppercase bg-slate-100 text-slate-700 border border-slate-200">
                                Tipe: ${escapeHtml(p.tipe_bukti)}
                            </span>
                            <span class="text-xs font-mono text-slate-400">#${p.id_portofolio}</span>
                        </div>
                        <h3 class="text-sm font-extrabold text-slate-900 leading-snug">
                            ${escapeHtml(p.portofolio)}
                        </h3>
                        <div class="flex items-center gap-2.5 pt-2 border-t border-slate-100">
                            <img src="${p.pas_foto}" alt="${p.nama}" class="w-7 h-7 rounded-full object-cover border border-slate-200 shrink-0">
                            <div class="text-xs overflow-hidden">
                                <span class="font-bold text-slate-800 block truncate">${escapeHtml(p.nama)}</span>
                                <span class="text-slate-500 font-mono text-[11px]">${escapeHtml(p.kelas)} ${escapeHtml(p.jurusan)}</span>
                            </div>
                        </div>
                    </div>
                    <div class="px-5 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-xs">
                        <button type="button" onclick="PresPorApp.searchNISN('${p.nisn}')" class="text-slate-600 hover:text-blue-900 font-medium transition">
                            Lihat Profil
                        </button>
                        <button 
                            type="button" 
                            onclick="PresPorApp.openEvidence('${escapeHtml(p.portofolio)}', '${escapeHtml(p.tipe_bukti)}', '${escapeHtml(p.bukti_portofolio)}')" 
                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md font-semibold text-xs bg-blue-900 text-white hover:bg-blue-800 transition"
                        >
                            Buka Bukti Portofolio
                        </button>
                    </div>
                </div>
            `).join('');
        },

        handleUploadPortofolioClick() {
            const sess = Session.get();
            if (sess.role !== 'user' || !sess.user) {
                this.showToast('Silakan login terlebih dahulu sebagai Siswa untuk mengunggah portofolio.', 'error');
                setTimeout(() => { window.location.href = 'login.html'; }, 1000);
                return;
            }
            window.location.href = 'dashboard.html?tab=portofolio';
        },

        // --- PAGE 4: LOGIN & REGISTRASI LOGIC ---
        renderLoginPage() {
            // Check if already logged in
            const sess = Session.get();
            if (sess.role === 'user') {
                window.location.href = 'dashboard.html';
                return;
            } else if (sess.role === 'admin') {
                window.location.href = 'admin.html';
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
                    window.location.href = 'admin.html';
                } else {
                    window.location.href = 'dashboard.html';
                }
            }, 800);
        },

        handleRegisterSubmit(e) {
            e.preventDefault();
            const form = e.target;
            const nisn = form.nisn.value.trim();
            const nama = form.nama.value.trim();
            const kelas = form.kelas.value;
            const jurusan = form.jurusan.value;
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
                jurusan,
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
                window.location.href = 'dashboard.html';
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
                window.location.href = 'login.html';
            }, 500);
        },

        // --- PAGE 5: DASHBOARD SISWA LOGIC ---
        renderDashboardPage() {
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
            const cardKelasJurusan = document.getElementById('student-card-kelas-jurusan');
            const cardGmail = document.getElementById('student-card-gmail');
            const cardAlamat = document.getElementById('student-card-alamat');

            if (cardAvatar) cardAvatar.src = currentStudent.pas_foto;
            if (cardName) cardName.textContent = currentStudent.nama;
            if (cardNISN) cardNISN.textContent = currentStudent.nisn;
            if (cardKelasJurusan) cardKelasJurusan.textContent = currentStudent.kelas + ' - ' + currentStudent.jurusan;
            if (cardGmail) cardGmail.textContent = currentStudent.gmail;
            if (cardAlamat) cardAlamat.textContent = currentStudent.alamat;

            // GitHub Style Elements in Dashboard
            const handleSlug = currentStudent.nama.toLowerCase().replace(/\s+/g, '-');
            const cardHandle = document.getElementById('student-card-handle');
            const cardReadmeTitle = document.getElementById('student-card-readme-title');
            const cardReadmeHeading = document.getElementById('student-card-readme-heading');
            const cardStats = document.getElementById('student-card-stats');
            const kpiChip = document.getElementById('student-kpi-chip');
            const whoamiJurusan = document.getElementById('student-whoami-jurusan');
            const featuredWorksRows = document.getElementById('student-featured-works-rows');

            if (cardHandle) cardHandle.textContent = '@' + handleSlug;
            if (cardReadmeTitle) cardReadmeTitle.textContent = handleSlug + ' / README.md';
            if (cardReadmeHeading) cardReadmeHeading.textContent = '@' + currentStudent.nama;
            if (whoamiJurusan) whoamiJurusan.textContent = currentStudent.kelas + ' ' + currentStudent.jurusan;

            const myPrestasi = db.prestasi.filter(p => p.nisn === currentStudent.nisn);
            const myPorto = db.portofolio.filter(p => p.nisn === currentStudent.nisn);
            if (cardStats) cardStats.textContent = `${myPrestasi.length} Prestasi • ${myPorto.length} Portofolio`;
            if (kpiChip) kpiChip.textContent = `● ${myPrestasi.length} prestasi // ${myPorto.length} portofolio`;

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
            } else if (tab === 'browse') {
                this.switchDashboardTab('browse');
            } else {
                this.switchDashboardTab('readme');
            }
        },

        switchDashboardTab(tabName) {
            const tabReadme = document.getElementById('tab-content-readme');
            const tabPrestasi = document.getElementById('tab-content-prestasi');
            const tabPorto = document.getElementById('tab-content-portofolio');
            const tabBrowse = document.getElementById('tab-content-browse');

            const btnReadme = document.getElementById('btn-tab-readme');
            const btnPrestasi = document.getElementById('btn-tab-prestasi');
            const btnPorto = document.getElementById('btn-tab-portofolio');
            const btnBrowse = document.getElementById('btn-tab-browse');

            const allTabs = [tabReadme, tabPrestasi, tabPorto, tabBrowse];
            const allBtns = [btnReadme, btnPrestasi, btnPorto, btnBrowse];

            allTabs.forEach(el => el?.classList.add('hidden'));
            allBtns.forEach(btn => {
                if (btn) {
                    btn.className = 'px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-200/60 transition flex items-center gap-1.5 shrink-0 whitespace-nowrap';
                }
            });

            const activeBlueClass = 'px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5 bg-blue-900 text-white shadow-xs shrink-0 whitespace-nowrap';

            if (tabName === 'prestasi') {
                tabPrestasi?.classList.remove('hidden');
                if (btnPrestasi) btnPrestasi.className = activeBlueClass;
            } else if (tabName === 'portofolio') {
                tabPorto?.classList.remove('hidden');
                if (btnPorto) btnPorto.className = activeBlueClass;
            } else if (tabName === 'browse') {
                tabBrowse?.classList.remove('hidden');
                if (btnBrowse) btnBrowse.className = activeBlueClass;
            } else {
                tabReadme?.classList.remove('hidden');
                if (btnReadme) btnReadme.className = 'px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-2 bg-slate-900 text-white shadow-xs shrink-0 whitespace-nowrap';
            }
        },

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
                    desc: `Bidang ${p.bidang_prestasi} (${p.tanggal || '2024'})`,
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

        renderStudentPrestasiList() {
            const student = Session.get().user;
            const db = Store.get();
            const myPrestasi = db.prestasi.filter(p => p.nisn === student.nisn);
            const container = document.getElementById('student-prestasi-list');
            if (!container) return;

            if (myPrestasi.length === 0) {
                container.innerHTML = `
                    <div class="py-10 text-center text-slate-500 text-xs">
                        Belum ada riwayat pengajuan prestasi. Silakan isi formulir di samping.
                    </div>
                `;
                return;
            }

            container.innerHTML = myPrestasi.map(p => `
                <div class="p-3.5 rounded-lg border border-slate-200 bg-white flex items-start justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-700">${escapeHtml(p.bidang_prestasi)}</span>
                            ${p.status === 'validated' 
                                ? '<span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Tervalidasi Resmi</span>'
                                : '<span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">Menunggu Kurasi Admin</span>'
                            }
                        </div>
                        <h4 class="text-xs font-bold text-slate-900">${escapeHtml(p.prestasi)}</h4>
                    </div>
                    <button 
                        type="button" 
                        onclick="PresPorApp.openEvidence('${escapeHtml(p.prestasi)}', 'img', '${p.bukti_prestasi}')" 
                        class="shrink-0 px-2.5 py-1 text-xs font-semibold bg-slate-50 border border-slate-300 rounded text-slate-700 hover:bg-slate-100 transition"
                    >
                        Bukti
                    </button>
                </div>
            `).join('');
        },

        handleStudentPrestasiSubmit(e) {
            e.preventDefault();
            const form = e.target;
            const student = Session.get().user;
            const prestasiTitle = form.prestasi.value.trim();
            const bidang = form.bidang ? form.bidang.value : (form.bidang_prestasi ? form.bidang_prestasi.value : 'Teknologi');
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
                jurusan: student.jurusan,
                pas_foto: student.pas_foto,
                prestasi: prestasiTitle,
                bidang: bidang,
                bidang_prestasi: bidang,
                tingkat: tingkat,
                tahun: tahun,
                bukti_prestasi: bukti,
                status: 'pending' // Queued for admin validation
            };

            db.prestasi.unshift(newPrestasi);
            Store.save(db);

            form.reset();
            this.renderStudentPrestasiList();
            this.renderFeaturedWorks();
            this.showToast('Pengajuan prestasi berhasil dikirim. Menunggu kurasi admin.', 'success');
        },

        renderStudentPortofolioList() {
            const student = Session.get().user;
            const db = Store.get();
            const myPorto = db.portofolio.filter(p => p.nisn === student.nisn);
            const container = document.getElementById('student-portofolio-list');
            if (!container) return;

            if (myPorto.length === 0) {
                container.innerHTML = `
                    <div class="py-10 text-center text-slate-500 text-xs">
                        Belum ada portofolio yang diunggah. Silakan tambahkan karya Anda melalui formulir.
                    </div>
                `;
                return;
            }

            container.innerHTML = myPorto.map(p => `
                <div class="p-3.5 rounded-lg border border-slate-200 bg-white flex items-start justify-between gap-3">
                    <div class="space-y-1.5 min-w-0 flex-1">
                        <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-mono uppercase bg-slate-100 text-slate-700 font-bold">Tipe: ${escapeHtml(p.tipe_bukti)}</span>
                        <h4 class="text-xs font-bold text-slate-900 break-words leading-snug">${escapeHtml(p.portofolio)}</h4>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <button 
                            type="button" 
                            onclick="PresPorApp.openEvidence('${escapeHtml(p.portofolio)}', '${escapeHtml(p.tipe_bukti)}', '${escapeHtml(p.bukti_portofolio)}')" 
                            class="px-2.5 py-1 text-xs font-semibold bg-slate-50 border border-slate-300 rounded text-slate-700 hover:bg-slate-100 transition min-touch-target flex items-center justify-center"
                        >
                            Buka
                        </button>
                        <button 
                            type="button" 
                            onclick="PresPorApp.deleteStudentPortofolio(${p.id_portofolio})" 
                            class="p-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 rounded transition min-touch-target flex items-center justify-center" 
                            title="Hapus"
                            aria-label="Hapus portofolio"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </div>
            `).join('');
        },

        handleStudentPortofolioSubmit(e) {
            e.preventDefault();
            const form = e.target;
            const student = Session.get().user;
            const portofolioTitle = form.portofolio.value.trim();
            const kategori = form.kategori ? form.kategori.value : 'Teknologi & Aplikasi';
            const tipe = form.tipe_bukti.value;
            const bukti = form.bukti_portofolio.value.trim();

            const db = Store.get();
            const newPorto = {
                id_portofolio: Date.now(),
                nisn: student.nisn,
                nama: student.nama,
                kelas: student.kelas,
                jurusan: student.jurusan,
                pas_foto: student.pas_foto,
                portofolio: portofolioTitle,
                kategori: kategori,
                tipe_bukti: tipe,
                bukti_portofolio: bukti
            };

            db.portofolio.unshift(newPorto);
            Store.save(db);

            form.reset();
            this.renderStudentPortofolioList();
            this.renderFeaturedWorks();
            this.showToast('Karya portofolio berhasil dipublikasikan ke direktori.', 'success');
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

        switchAdminTab(tabName) {
            const tabKurasi = document.getElementById('admin-tab-kurasi');
            const tabSiswa = document.getElementById('admin-tab-siswa');
            const tabBerita = document.getElementById('admin-tab-berita');

            const btnKurasi = document.getElementById('btn-admin-kurasi');
            const btnSiswa = document.getElementById('btn-admin-siswa');
            const btnBerita = document.getElementById('btn-admin-berita');

            [tabKurasi, tabSiswa, tabBerita].forEach(t => t?.classList.add('hidden'));
            [btnKurasi, btnSiswa, btnBerita].forEach(b => {
                if (b) b.className = 'px-4 py-2.5 text-xs font-semibold rounded-lg text-slate-600 hover:text-slate-900 transition';
            });

            if (tabName === 'kurasi') {
                tabKurasi?.classList.remove('hidden');
                if (btnKurasi) btnKurasi.className = 'px-4 py-2.5 text-xs font-semibold rounded-lg bg-blue-900 text-white shadow-xs';
            } else if (tabName === 'siswa') {
                tabSiswa?.classList.remove('hidden');
                if (btnSiswa) btnSiswa.className = 'px-4 py-2.5 text-xs font-semibold rounded-lg bg-blue-900 text-white shadow-xs';
            } else if (tabName === 'berita') {
                tabBerita?.classList.remove('hidden');
                if (btnBerita) btnBerita.className = 'px-4 py-2.5 text-xs font-semibold rounded-lg bg-blue-900 text-white shadow-xs';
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
        },

        // Admin: Kurasi Prestasi
        renderAdminPrestasiTable() {
            const db = Store.get();
            const statusFilter = document.getElementById('admin-filter-status')?.value || 'semua';
            let list = [...db.prestasi];

            if (statusFilter !== 'semua') {
                list = list.filter(p => p.status === statusFilter);
            }

            const tbody = document.getElementById('admin-prestasi-tbody');
            if (!tbody) return;

            if (list.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="text-center py-8 text-slate-500 text-xs">
                            Tidak ada data prestasi pada filter yang dipilih.
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = list.map(p => `
                <tr>
                    <td class="font-mono text-xs">${p.id_prestasi}</td>
                    <td>
                        <div class="flex items-center gap-2.5">
                            <img src="${p.pas_foto}" alt="${p.nama}" class="w-8 h-8 rounded-full object-cover border border-slate-200">
                            <div>
                                <div class="font-bold text-xs text-slate-900">${escapeHtml(p.nama)}</div>
                                <div class="text-[11px] font-mono text-slate-500">${escapeHtml(p.nisn)} &bull; ${escapeHtml(p.kelas)} ${escapeHtml(p.jurusan)}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="text-xs font-semibold text-slate-900">${escapeHtml(p.prestasi)}</div>
                        <span class="inline-block px-1.5 py-0.5 rounded text-[10px] bg-slate-100 text-slate-600 font-medium mt-0.5">Bidang: ${escapeHtml(p.bidang_prestasi)}</span>
                    </td>
                    <td>
                        <button 
                            type="button" 
                            onclick="PresPorApp.openEvidence('${escapeHtml(p.prestasi)}', 'img', '${p.bukti_prestasi}')" 
                            class="px-2.5 py-1 text-xs font-semibold bg-white border border-slate-300 rounded text-slate-700 hover:bg-slate-100 transition"
                        >
                            Pratinjau Bukti
                        </button>
                    </td>
                    <td>
                        ${p.status === 'validated'
                            ? '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Tervalidasi</span>'
                            : '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Menunggu</span>'
                        }
                    </td>
                    <td class="text-right">
                        <div class="inline-flex items-center gap-1">
                            ${p.status !== 'validated' ? `
                                <button 
                                    type="button" 
                                    onclick="PresPorApp.adminUpdatePrestasiStatus(${p.id_prestasi}, 'validated')" 
                                    class="px-2.5 py-1 text-xs font-bold text-white bg-emerald-700 rounded hover:bg-emerald-600 transition"
                                >
                                    Validasi (ACC)
                                </button>
                            ` : ''}
                            <button 
                                type="button" 
                                onclick="PresPorApp.adminDeletePrestasi(${p.id_prestasi})" 
                                class="px-2.5 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50 rounded border border-rose-200 transition"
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

        // Admin: Master Data Siswa CRUD
        renderAdminSiswaTable() {
            const db = Store.get();
            const students = db.users.filter(u => u.role === 'user');
            const tbody = document.getElementById('admin-siswa-tbody');
            if (!tbody) return;

            tbody.innerHTML = students.map(s => `
                <tr>
                    <td>
                        <div class="flex items-center gap-2.5">
                            <img src="${s.pas_foto}" alt="${s.nama}" class="w-8 h-8 rounded-full object-cover border border-slate-200">
                            <div>
                                <div class="font-bold text-xs text-slate-900">${escapeHtml(s.nama)}</div>
                                <div class="text-[11px] text-slate-500">${escapeHtml(s.gmail)}</div>
                            </div>
                        </div>
                    </td>
                    <td class="font-mono text-xs font-bold text-slate-800">${escapeHtml(s.nisn)}</td>
                    <td class="text-xs">${escapeHtml(s.kelas)}</td>
                    <td class="text-xs font-semibold">${escapeHtml(s.jurusan)}</td>
                    <td class="text-xs text-slate-600 max-w-xs truncate">${escapeHtml(s.alamat)}</td>
                    <td class="text-right">
                        <div class="inline-flex items-center gap-1.5">
                            <button 
                                type="button" 
                                onclick="PresPorApp.searchNISN('${s.nisn}')" 
                                class="px-2 py-1 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded transition"
                            >
                                Kartu
                            </button>
                            <button 
                                type="button" 
                                onclick="PresPorApp.adminDeleteSiswa(${s.id_user})" 
                                class="px-2 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50 rounded border border-rose-200 transition"
                            >
                                Hapus
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        },

        handleAdminAddSiswa(e) {
            e.preventDefault();
            const form = e.target;
            const nisn = form.nisn.value.trim();
            const nama = form.nama.value.trim();
            const kelas = form.kelas.value;
            const jurusan = form.jurusan.value;
            const alamat = form.alamat.value.trim();
            const gmail = form.gmail.value.trim();
            const password = form.password.value || 'siswa123';
            let pas_foto = form.pas_foto.value.trim();

            if (!pas_foto) {
                pas_foto = 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=240&h=240&fit=crop&crop=faces';
            }

            const db = Store.get();
            if (db.users.some(u => u.nisn === nisn)) {
                this.showToast('NISN sudah terdaftar.', 'error');
                return;
            }

            const newSiswa = {
                id_user: Date.now(),
                nisn,
                nama,
                kelas,
                jurusan,
                alamat,
                gmail,
                pas_foto,
                password,
                role: 'user'
            };

            db.users.push(newSiswa);
            Store.save(db);

            form.reset();
            this.updateAdminKPI();
            this.renderAdminSiswaTable();
            this.showToast('Data siswa baru berhasil ditambahkan.', 'success');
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

        // Admin: Berita & Pengumuman
        renderAdminBeritaList() {
            const db = Store.get();
            const container = document.getElementById('admin-berita-list');
            if (!container) return;

            if (db.berita.length === 0) {
                container.innerHTML = '<div class="py-6 text-center text-xs text-slate-500">Belum ada rilis berita sekolah.</div>';
                return;
            }

            container.innerHTML = db.berita.map(b => `
                <div class="p-3.5 rounded-lg border border-slate-200 bg-white flex items-start justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-700">${escapeHtml(b.kategori)}</span>
                            <span class="text-[11px] font-mono text-slate-400">${escapeHtml(b.tanggal)}</span>
                            ${b.trending ? '<span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700">Trending</span>' : ''}
                        </div>
                        <h4 class="text-xs font-bold text-slate-900">${escapeHtml(b.judul)}</h4>
                        <p class="text-xs text-slate-500 line-clamp-2">${escapeHtml(b.ringkasan)}</p>
                    </div>
                    <button 
                        type="button" 
                        onclick="PresPorApp.adminDeleteBerita(${b.id_berita})" 
                        class="shrink-0 p-1.5 text-rose-600 hover:bg-rose-50 rounded border border-rose-200 transition" 
                        title="Hapus Berita"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </div>
            `).join('');
        },

        handleAdminAddBerita(e) {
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

            form.reset();
            this.updateAdminKPI();
            this.renderAdminBeritaList();
            this.showToast('Rilis berita kesiswaan berhasil dipublikasikan ke Beranda.', 'success');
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


