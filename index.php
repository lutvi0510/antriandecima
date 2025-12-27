<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Antrian Digital - KPP Pratama Depok Cimanggis</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@700&family=Inter:wght@400;600;700&display=swap');
        
        .number-font {
            font-family: 'Orbitron', sans-serif;
        }
        
        .glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .gradient-bg {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
        }

        @keyframes pulse-red {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); color: #ef4444; }
        }

        .calling {
            animation: pulse-red 1s infinite;
        }

        .video-container {
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
    </style>
</head>
<body class="bg-gray-100 font-[Inter] min-h-screen">

    <!-- Overlay Aktivasi Audio -->
    <div id="audio-overlay" class="fixed inset-0 bg-blue-900/90 z-[100] flex items-center justify-center p-4">
        <div class="bg-white p-8 rounded-3xl max-w-md w-full text-center shadow-2xl">
            <div class="w-20 h-20 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"></path></svg>
            </div>
            <h2 class="text-2xl font-bold mb-4">Aktifkan Suara Sistem</h2>
            <p class="text-gray-600 mb-8">Klik tombol di bawah untuk mengizinkan peramban memutar suara panggilan antrian.</p>
            <button onclick="enableAudio()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl transition shadow-lg text-lg">Mulai Antrian</button>
        </div>
    </div>

    <div id="app" class="p-4 md:p-8">
        <!-- Status Bar -->
        <div id="status-bar" class="max-w-7xl mx-auto mb-4 flex justify-between items-center text-[10px] text-gray-500 font-mono uppercase tracking-widest">
            <div class="flex items-center gap-2">
                <span id="sync-indicator" class="w-2 h-2 rounded-full bg-red-500"></span>
                <span id="sync-text" class="transition-all duration-300">Menghubungkan...</span>
            </div>
            <div id="user-id-display">ID: MEMUAT...</div>
        </div>

        <!-- Mode Switcher -->
        <div class="max-w-6xl mx-auto mb-6 flex justify-center">
            <div class="bg-white p-1 rounded-xl shadow-sm inline-flex">
                <button onclick="switchMode('monitor')" id="btn-monitor" class="px-6 py-2 rounded-lg font-semibold transition-all bg-blue-600 text-white">Monitor Antrian</button>
                <button onclick="switchMode('admin')" id="btn-admin" class="px-6 py-2 rounded-lg font-semibold transition-all text-gray-600 hover:bg-gray-100">Panel Petugas Loket</button>
            </div>
        </div>

        <!-- TAMPILAN MONITOR -->
        <div id="view-monitor" class="max-w-7xl mx-auto space-y-6">
            <div class="gradient-bg rounded-3xl p-6 text-white shadow-2xl flex flex-col md:flex-row justify-between items-center">
                <div class="flex items-center gap-5">
                    <div class="bg-white p-2 rounded-2xl">
                        <img src="logo.png" alt="Logo" class="w-30 h-14 object-contain" onerror="this.src='https://via.placeholder.com/60?text=KPP'">
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold uppercase tracking-wider">KPP Pratama Depok Cimanggis</h1>
                        <p class="opacity-80 font-medium">Harap menunggu nomor Anda dipanggil dengan tenang.</p>
                    </div>
                </div>
                <div class="mt-4 md:mt-0 text-right">
                    <div id="clock" class="text-2xl font-bold">00:00:00</div>
                    <div class="opacity-80" id="date-now">...</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-8">
                    <div class="bg-black aspect-video rounded-3xl overflow-hidden video-container relative border-4 border-white h-full">
                        <video id="bg-video" class="w-full h-full object-cover" loop playsinline>
                            <source src="video.mp4" type="video/mp4">
                        </video>
                    </div>
                </div>

                <div class="lg:col-span-4 flex flex-col gap-6">
                    <div class="glass rounded-3xl p-8 shadow-xl border-t-8 border-blue-600 flex flex-col items-center justify-center text-center flex-grow">
                        <span class="text-gray-500 font-semibold uppercase tracking-widest text-sm mb-4">Nomor Antrian Sekarang</span>
                        <div id="main-number" class="number-font text-8xl md:text-9xl leading-none text-blue-900 mb-4 transition-all duration-500">
                            000
                        </div>
                        <div id="main-counter" class="bg-blue-100 text-blue-800 px-6 py-2 rounded-full font-bold text-xl uppercase tracking-widest">
                            MENUNGGU...
                        </div>
                    </div>
                </div>
            </div>

            <div id="history-container" class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4"></div>

            <div class="bg-white p-4 rounded-2xl shadow-lg border-l-8 border-blue-600">
                <div class="flex items-center w-full">
                    <div class="bg-blue-600 text-white px-6 py-2 rounded-xl font-bold mr-4 shrink-0 shadow-sm">INFO</div>
                    <div class="flex-grow overflow-hidden">
                        <marquee class="text-blue-900 font-bold text-xl block mt-1" scrollamount="6">Harap siapkan KTP dan dokumen pendukung lainnya sebelum dipanggil ke loket. Terima kasih atas kerjasama Anda.</marquee>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAMPILAN ADMIN -->
        <div id="view-admin" class="max-w-4xl mx-auto space-y-6 hidden">
            <div class="bg-white p-8 rounded-3xl shadow-xl">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 border-b pb-6 gap-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Panel Kontrol Petugas</h2>
                        <p class="text-gray-500">Pilih loket Anda untuk sinkronisasi antar laptop.</p>
                    </div>
                    <div class="flex gap-3">
                        <select id="select-admin-loket" onchange="changeAdminLoket(this.value)" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3 font-semibold outline-none"></select>
                        <button onclick="addLoket()" class="bg-green-600 hover:bg-green-700 text-white font-bold px-4 py-2 rounded-xl transition shadow-sm flex items-center text-sm">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Tambah Loket
                        </button>
                    </div>
                </div>
                
                <div class="flex justify-center">
                    <div id="admin-cards-container" class="w-full max-w-md"></div>
                </div>

                <div class="mt-12 flex flex-col md:flex-row justify-between items-center p-6 bg-red-50 rounded-2xl gap-4">
                    <div class="text-red-700 text-sm">
                        <p class="font-bold">Reset Global</p>
                        <p>Tindakan ini akan mereset nomor antrian di semua perangkat yang terhubung.</p>
                    </div>
                    <button onclick="resetQueue()" class="bg-red-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-red-700 transition">Reset Sekarang</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Input Manual -->
    <div id="manual-modal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-3xl p-8 max-w-sm w-full shadow-2xl">
            <h3 class="text-xl font-bold mb-4">Panggil Nomor Manual</h3>
            <p class="text-gray-600 mb-6 text-sm">Masukkan nomor antrian yang ingin Anda panggil.</p>
            <input type="number" id="manual-num-input" class="w-full text-4xl font-bold text-center border-2 border-gray-200 rounded-2xl p-4 mb-6 focus:border-blue-500 outline-none" placeholder="000">
            <div class="grid grid-cols-2 gap-4">
                <button onclick="closeManualModal()" class="py-3 font-bold text-gray-500 hover:bg-gray-100 rounded-xl transition">Batal</button>
                <button onclick="submitManualCall()" class="py-3 font-bold bg-blue-600 text-white rounded-xl hover:bg-blue-700 shadow-lg transition">Panggil</button>
            </div>
        </div>
    </div>

    <audio id="bell" src="https://assets.mixkit.co/active_storage/sfx/2571/2571-preview.mp3" preload="auto"></audio>

    <script type="module">
        import { initializeApp } from 'https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js';
        import { getAuth, onAuthStateChanged, signInAnonymously, signInWithCustomToken } from 'https://www.gstatic.com/firebasejs/11.6.1/firebase-auth.js';
        import { getFirestore, doc, setDoc, onSnapshot, updateDoc } from 'https://www.gstatic.com/firebasejs/11.6.1/firebase-firestore.js';

        // Konfigurasi Firebase
        const firebaseConfig = {
            apiKey: "AIzaSyAirOu76gl7LF5_7pciB7i7JOK7OmfB3z0",
            authDomain: "antrian-decima.firebaseapp.com",
            projectId: "antrian-decima",
            storageBucket: "antrian-decima.firebasestorage.app",
            messagingSenderId: "371641324428",
            appId: "1:371641324428:web:1fd93422cec00605873ca9",
            measurementId: "G-TVDB264BPL"
        };
        
        const app = initializeApp(firebaseConfig);
        const auth = getAuth(app);
        const db = getFirestore(app);
        const appId = "antrian-decima";

        // State Aplikasi
        let currentQueue = 0;
        let counters = [1, 2, 3];
        let counterLastNumbers = { 1: 0, 2: 0, 3: 0 };
        let currentAdminLoket = 1;
        let activeManualCounter = null;
        let lastAnnouncedTimestamp = 0;

        // Inisialisasi Auth
        const init = async () => {
            const syncText = document.getElementById('sync-text');
            try {
                if (typeof __initial_auth_token !== 'undefined' && __initial_auth_token) {
                    await signInWithCustomToken(auth, __initial_auth_token);
                } else {
                    await signInAnonymously(auth);
                }
            } catch (error) {
                console.error("Auth Gagal:", error);
                if (error.code === 'auth/configuration-not-found') {
                    syncText.innerText = "Error: Aktifkan 'Anonymous' di Firebase Console";
                    syncText.classList.add('text-red-500', 'font-bold');
                }
            }
        };

        onAuthStateChanged(auth, (user) => {
            if (user) {
                document.getElementById('user-id-display').innerText = `ID: ${user.uid}`;
                startSync();
            }
        });

        // Path dokumen Firestore (6 segmen)
        const getDocRef = () => doc(db, 'artifacts', appId, 'public', 'data', 'queue_collection', 'main_state');

        // Fungsi Aktivasi Audio
        window.enableAudio = () => {
            const bell = document.getElementById('bell');
            const video = document.getElementById('bg-video');
            
            bell.play().then(() => {
                bell.pause();
                bell.currentTime = 0;
            }).catch(e => console.log("Audio diblokir"));

            if (video) video.play().catch(e => console.log("Video diblokir"));
            
            document.getElementById('audio-overlay').style.display = 'none';
            // Trigger suara kosong untuk inisialisasi speech engine
            window.speechSynthesis.speak(new SpeechSynthesisUtterance(""));
        };

        // Sinkronisasi Firestore
        const startSync = () => {
            const queueDocRef = getDocRef();

            onSnapshot(queueDocRef, (snapshot) => {
                if (snapshot.exists()) {
                    const data = snapshot.data();
                    currentQueue = data.currentQueue || 0;
                    counters = data.counters || [1, 2, 3];
                    counterLastNumbers = data.counterLastNumbers || { 1: 0, 2: 0, 3: 0 };

                    document.getElementById('sync-indicator').classList.replace('bg-red-500', 'bg-green-500');
                    document.getElementById('sync-text').innerText = "Tersinkronisasi";
                    document.getElementById('sync-text').classList.remove('text-red-500');

                    if (data.lastCall && data.lastCall.timestamp > lastAnnouncedTimestamp) {
                        lastAnnouncedTimestamp = data.lastCall.timestamp;
                        updateMainDisplay(data.lastCall.number, data.lastCall.loket);
                        
                        const isMonitor = !document.getElementById('view-monitor').classList.contains('hidden');
                        if (isMonitor) {
                            speak(data.lastCall.number, data.lastCall.loket);
                        }
                    } else if (currentQueue === 0 && lastAnnouncedTimestamp > 0) {
                        updateMainDisplay(0, "MENUNGGU...");
                    }

                    renderLoketSelect();
                    renderLoketsUI();
                } else {
                    setDoc(queueDocRef, {
                        currentQueue: 0,
                        counters: [1, 2, 3],
                        counterLastNumbers: { 1: 0, 2: 0, 3: 0 },
                        lastCall: null
                    });
                }
            }, (error) => {
                console.error("Firestore Error:", error);
                document.getElementById('sync-indicator').classList.replace('bg-green-500', 'bg-red-500');
                document.getElementById('sync-text').innerText = "Koneksi Terputus";
            });
        };

        function updateMainDisplay(num, loketText) {
            const mainNumEl = document.getElementById('main-number');
            const mainCounterEl = document.getElementById('main-counter');
            if (!mainNumEl) return;
            
            mainNumEl.innerText = num.toString().padStart(3, '0');
            mainCounterEl.innerText = typeof loketText === 'number' ? "LOKET " + loketText : loketText;
            
            if (num > 0) {
                mainNumEl.classList.add('calling');
                setTimeout(() => mainNumEl.classList.remove('calling'), 5000);
            }
        }

        window.callQueue = async (counterId) => {
            const newNum = currentQueue + 1;
            const newLastNumbers = { ...counterLastNumbers };
            newLastNumbers[counterId] = newNum;
            
            try {
                await updateDoc(getDocRef(), {
                    currentQueue: newNum,
                    counterLastNumbers: newLastNumbers,
                    lastCall: { number: newNum, loket: counterId, timestamp: Date.now() }
                });
            } catch (e) { console.error(e); }
        };

        window.submitManualCall = async () => {
            const num = parseInt(document.getElementById('manual-num-input').value);
            if (isNaN(num) || num < 0) return;
            
            const newLastNumbers = { ...counterLastNumbers };
            newLastNumbers[activeManualCounter] = num;
            
            try {
                await updateDoc(getDocRef(), {
                    currentQueue: num > currentQueue ? num : currentQueue,
                    counterLastNumbers: newLastNumbers,
                    lastCall: { number: num, loket: activeManualCounter, timestamp: Date.now() }
                });
            } catch (e) { console.error(e); }
            closeManualModal();
        };

        window.recall = async (counterId) => {
            const num = counterLastNumbers[counterId];
            if (num === 0) return;
            try {
                await updateDoc(getDocRef(), {
                    lastCall: { number: num, loket: counterId, timestamp: Date.now() }
                });
            } catch (e) { console.error(e); }
        };

        window.addLoket = async () => {
            const nextId = counters.length > 0 ? Math.max(...counters) + 1 : 1;
            const newCounters = [...counters, nextId];
            const newLastNumbers = { ...counterLastNumbers };
            newLastNumbers[nextId] = 0;
            try {
                await updateDoc(getDocRef(), { 
                    counters: newCounters,
                    counterLastNumbers: newLastNumbers
                });
            } catch (e) { console.error(e); }
        };

        window.removeLoket = async (id) => {
            if (confirm(`Hapus Loket ${id}?`)) {
                const newCounters = counters.filter(c => c !== id);
                const newLastNumbers = { ...counterLastNumbers };
                delete newLastNumbers[id];
                try {
                    await updateDoc(getDocRef(), { 
                        counters: newCounters,
                        counterLastNumbers: newLastNumbers
                    });
                } catch (e) { console.error(e); }
            }
        };

        window.resetQueue = async () => {
            if (confirm('Reset seluruh data antrian di semua perangkat?')) {
                const resetNumbers = {};
                counters.forEach(c => resetNumbers[c] = 0);
                try {
                    await setDoc(getDocRef(), {
                        currentQueue: 0,
                        counters: counters,
                        counterLastNumbers: resetNumbers,
                        lastCall: null
                    });
                } catch (e) { console.error(e); }
            }
        };

        window.renderLoketSelect = () => {
            const select = document.getElementById('select-admin-loket');
            if (!select) return;
            select.innerHTML = '';
            counters.forEach(id => {
                const opt = document.createElement('option');
                opt.value = id;
                opt.innerText = `LOKET ${id}`;
                if (id == currentAdminLoket) opt.selected = true;
                select.appendChild(opt);
            });
        };

        window.renderLoketsUI = () => {
            const historyContainer = document.getElementById('history-container');
            const adminContainer = document.getElementById('admin-cards-container');
            
            if (historyContainer) historyContainer.innerHTML = '';
            if (adminContainer) adminContainer.innerHTML = '';

            counters.forEach(id => {
                if (historyContainer) {
                    const histCard = document.createElement('div');
                    histCard.className = "bg-white p-4 rounded-2xl shadow-md text-center border-b-4 border-blue-500";
                    histCard.innerHTML = `
                        <span class="text-xs font-bold text-gray-400 block mb-1">LOKET ${id}</span>
                        <span class="number-font text-3xl text-gray-800">${counterLastNumbers[id] || 0}</span>
                    `;
                    historyContainer.appendChild(histCard);
                }
            });

            if (adminContainer && counters.includes(currentAdminLoket)) {
                const id = currentAdminLoket;
                const adminCard = document.createElement('div');
                adminCard.className = "p-10 rounded-3xl border-2 border-blue-100 bg-white flex flex-col items-center shadow-xl";
                adminCard.innerHTML = `
                    <div class="w-full flex justify-between items-center mb-6">
                        <span class="font-bold text-2xl text-blue-600">LOKET ${id}</span>
                        <button onclick="removeLoket(${id})" class="text-red-400 hover:text-red-600 p-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </div>
                    <div class="number-font text-8xl mb-10 text-gray-800">${counterLastNumbers[id] || 0}</div>
                    <div class="w-full space-y-4">
                        <button onclick="callQueue(${id})" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-5 rounded-2xl transition shadow-lg text-xl">Panggil Berikutnya</button>
                        <div class="grid grid-cols-2 gap-4">
                            <button onclick="recall(${id})" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-4 rounded-2xl text-lg">Ulangi</button>
                            <button onclick="openManualModal(${id})" class="bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold py-4 rounded-2xl text-lg">Manual</button>
                        </div>
                    </div>
                `;
                adminContainer.appendChild(adminCard);
            }
        };

        window.changeAdminLoket = (val) => { currentAdminLoket = parseInt(val); renderLoketsUI(); };
        window.openManualModal = (id) => { activeManualCounter = id; document.getElementById('manual-modal').classList.replace('hidden', 'flex'); };
        window.closeManualModal = () => document.getElementById('manual-modal').classList.replace('flex', 'hidden');

        window.switchMode = (mode) => {
            const monitor = document.getElementById('view-monitor');
            const admin = document.getElementById('view-admin');
            const btnMonitor = document.getElementById('btn-monitor');
            const btnAdmin = document.getElementById('btn-admin');
            const video = document.getElementById('bg-video');

            if (mode === 'monitor') {
                monitor.classList.remove('hidden');
                admin.classList.add('hidden');
                btnMonitor.className = "px-6 py-2 rounded-lg font-semibold bg-blue-600 text-white";
                btnAdmin.className = "px-6 py-2 rounded-lg font-semibold text-gray-600 hover:bg-gray-100";
                if (video) video.play().catch(() => {});
            } else {
                monitor.classList.add('hidden');
                admin.classList.remove('hidden');
                btnAdmin.className = "px-6 py-2 rounded-lg font-semibold bg-blue-600 text-white";
                btnMonitor.className = "px-6 py-2 rounded-lg font-semibold text-gray-600 hover:bg-gray-100";
            }
        };

        // Fungsi Utama Pertuturan (Speech)
        function speak(number, loket) {
            // BATALKAN sebarang proses suara yang sedang berjalan
            window.speechSynthesis.cancel();
            
            const bell = document.getElementById('bell');
            const video = document.getElementById('bg-video');
            
            if (video) video.volume = 0.1;
            
            if (bell) {
                bell.pause();
                bell.currentTime = 0;
                bell.play().catch(e => console.log("Audio diblokir"));
            }
            
            // Logika untuk memastikan suara selalu bisa dipanggil (Chrome Bug Fix)
            setTimeout(() => {
                const text = `Nomor antrian, ${number}. Silakan menuju ke, loket, ${loket}`;
                
                // Reset status engine
                window.speechSynthesis.resume();
                
                const utterance = new SpeechSynthesisUtterance(text);
                
                // Cari suara Bahasa Indonesia
                const voices = window.speechSynthesis.getVoices();
                const indonesianVoice = voices.find(v => v.lang.startsWith('id') || v.lang.startsWith('ms'));
                if (indonesianVoice) utterance.voice = indonesianVoice;
                
                utterance.lang = 'id-ID';
                utterance.rate = 0.9;
                utterance.pitch = 1;
                
                // Handler saat selesai atau error
                utterance.onend = () => { if (video) video.volume = 1.0; };
                utterance.onerror = () => { if (video) video.volume = 1.0; };
                
                // Simpan ke window agar tidak di-garbage collect
                window.lastUtterance = utterance;
                
                window.speechSynthesis.speak(utterance);
            }, 1500);
        }

        // Pre-load suara
        if ('speechSynthesis' in window) {
            window.speechSynthesis.getVoices();
            window.speechSynthesis.onvoiceschanged = () => {
                console.log("Suara sistem siap.");
            };
        }

        function updateTime() {
            const now = new Date();
            const timeEl = document.getElementById('clock');
            const dateEl = document.getElementById('date-now');
            if (timeEl) timeEl.innerText = now.toLocaleTimeString('id-ID', { hour12: false });
            if (dateEl) dateEl.innerText = now.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
        }

        init();
        updateTime();
        setInterval(updateTime, 1000);
    </script>
</body>
</html>