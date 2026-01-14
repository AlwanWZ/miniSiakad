@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div style="padding: 30px 20px; min-height: 100vh;">
    <div style="max-width: 1400px; margin: 0 auto;">
        <!-- Header dengan Greeting -->
        <div style="margin-bottom: 40px;">
            <h1 style="font-size: 32px; font-weight: 800; margin: 0; color: #1e293b;">
                <i class="fas fa-chart-line" style="margin-right: 12px; color: #667eea;"></i>
                Dashboard Admin
            </h1>
            <p style="color: #64748b; margin: 8px 0 0 0; font-size: 14px;">
                Selamat datang kembali! Berikut adalah ringkasan sistem Anda hari ini.
            </p>
            <div style="margin-top: 12px; font-size: 12px; color: #94a3b8;">
                <i class="fas fa-clock"></i> 
                <span id="current-time"></span>
            </div>
        </div>

        <!-- Statistics Cards - Row 1 (Admin Tasks) -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <!-- Pending Approvals -->
            <div style="background: white; border-radius: 14px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); transition: all 0.3s ease; border: 1px solid #e2e8f0; cursor: pointer;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 24px rgba(249, 115, 22, 0.12)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.08)'">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <div style="font-size: 13px; color: #94a3b8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">
                            <i class="fas fa-hourglass-end"></i> Menunggu Persetujuan
                        </div>
                        <div style="font-size: 32px; font-weight: 800; color: #ea580c; margin: 0;">12</div>
                        <div style="font-size: 12px; color: #ea580c; margin-top: 8px;">
                            <i class="fas fa-arrow-up"></i> Segera selesaikan
                        </div>
                    </div>
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #fed7aa, #fdba74); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 28px; color: #ea580c;">
                        <i class="fas fa-tasks"></i>
                    </div>
                </div>
            </div>

            <!-- New Submissions -->
            <div style="background: white; border-radius: 14px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); transition: all 0.3s ease; border: 1px solid #e2e8f0; cursor: pointer;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 24px rgba(59, 130, 246, 0.12)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.08)'">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <div style="font-size: 13px; color: #94a3b8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">
                            <i class="fas fa-inbox"></i> Kiriman Baru
                        </div>
                        <div style="font-size: 32px; font-weight: 800; color: #1e293b; margin: 0;">28</div>
                        <div style="font-size: 12px; color: #3b82f6; margin-top: 8px;">
                            <i class="fas fa-check-circle"></i> Siap diproses
                        </div>
                    </div>
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #dbeafe, #bfdbfe); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 28px; color: #3b82f6;">
                        <i class="fas fa-inbox"></i>
                    </div>
                </div>
            </div>

            <!-- Active Users Today -->
            <div style="background: white; border-radius: 14px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); transition: all 0.3s ease; border: 1px solid #e2e8f0; cursor: pointer;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 24px rgba(16, 185, 129, 0.12)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.08)'">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <div style="font-size: 13px; color: #94a3b8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">
                            <i class="fas fa-user-check" style="color: #10b981;"></i> Pengguna Aktif
                        </div>
                        <div style="font-size: 32px; font-weight: 800; color: #1e293b; margin: 0;">847</div>
                        <div style="font-size: 12px; color: #10b981; margin-top: 8px;">
                            <i class="fas fa-circle" style="font-size: 8px; color: #10b981; animation: pulse 2s infinite;"></i> Online sekarang
                        </div>
                    </div>
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #dcfce7, #bbf7d0); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 28px; color: #10b981; position: relative;">
                        <i class="fas fa-user-check"></i>
                        <span style="position: absolute; top: 0; right: 0; width: 18px; height: 18px; background: #10b981; border-radius: 50%; border: 3px solid white; display: flex; align-items: center; justify-content: center; font-size: 10px; color: white; animation: pulse 2s infinite;">
                            <i class="fas fa-check" style="font-size: 8px;"></i>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Reports/Complaints -->
            <div style="background: white; border-radius: 14px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); transition: all 0.3s ease; border: 1px solid #e2e8f0; cursor: pointer;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 24px rgba(239, 68, 68, 0.12)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.08)'">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <div style="font-size: 13px; color: #94a3b8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">
                            <i class="fas fa-exclamation-triangle"></i> Laporan
                        </div>
                        <div style="font-size: 32px; font-weight: 800; color: #1e293b; margin: 0;">5</div>
                        <div style="font-size: 12px; color: #ef4444; margin-top: 8px;">
                            <i class="fas fa-alert-circle"></i> Butuh tindakan
                        </div>
                    </div>
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #fee2e2, #fecaca); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 28px; color: #ef4444;">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sistem Status & Info -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <!-- Last Activity -->
            <div style="background: white; border-radius: 14px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: 1px solid #e2e8f0;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <div style="font-size: 13px; color: #94a3b8; font-weight: 600; text-transform: uppercase;">
                        <i class="fas fa-history" style="margin-right: 8px;"></i> Aktivitas Terakhir
                    </div>
                </div>
                <div style="font-size: 14px; font-weight: 700; color: #1e293b; margin-bottom: 4px;">Admin John Doe</div>
                <div style="font-size: 12px; color: #64748b; margin-bottom: 4px;">Menyetujui pengumuman baru</div>
                <div style="font-size: 11px; color: #94a3b8;">
                    <i class="fas fa-clock"></i> Hari ini, 14:32
                </div>
            </div>

            <!-- User Statistics -->
            <div style="background: white; border-radius: 14px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: 1px solid #e2e8f0;">
                <div style="font-size: 13px; color: #94a3b8; font-weight: 600; text-transform: uppercase; margin-bottom: 16px;">
                    <i class="fas fa-chart-pie" style="margin-right: 8px;"></i> Statistik Pengguna
                </div>
                <div style="font-size: 12px; color: #64748b; display: flex; flex-direction: column; gap: 8px;">
                    <div><span style="color: #1e293b; font-weight: 600;">1,245</span> Total Pengguna</div>
                    <div><span style="color: #1e293b; font-weight: 600;">847</span> Aktif Hari Ini</div>
                    <div><span style="color: #1e293b; font-weight: 600;">68%</span> Tingkat Aktivitas</div>
                </div>
            </div>

            <!-- Admin Notes -->
            <div style="background: white; border-radius: 14px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: 1px solid #e2e8f0;">
                <div style="font-size: 13px; color: #94a3b8; font-weight: 600; text-transform: uppercase; margin-bottom: 16px;">
                    <i class="fas fa-sticky-note" style="margin-right: 8px;"></i> Catatan
                </div>
                <div style="font-size: 12px; color: #64748b; padding: 12px; background: #f8fafc; border-radius: 8px; border-left: 3px solid #667eea;">
                    Jangan lupa review laporan permasalahan minggu ini
                </div>
            </div>
        </div>

        <!-- Recent Activities & Quick Actions -->
        <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 20px; margin-bottom: 30px;">
            <!-- Pending Tasks -->
            <div style="background: white; border-radius: 14px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: 1px solid #e2e8f0;">
                <div style="font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 20px;">
                    <i class="fas fa-list-check" style="margin-right: 8px; color: #ea580c;"></i> Tugas Tertangguhkan
                </div>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <div style="padding: 12px; background: #fef3c7; border-left: 3px solid #f59e0b; border-radius: 6px;">
                        <div style="font-size: 13px; font-weight: 600; color: #1e293b;">Review Pengumuman Baru</div>
                        <div style="font-size: 12px; color: #42526e; margin-top: 4px;">Dari: Admin Marketing</div>
                        <div style="font-size: 11px; color: #666d7d; margin-top: 4px;"><i class="fas fa-clock"></i> 2 jam lalu</div>
                    </div>
                    <div style="padding: 12px; background: #fee2e2; border-left: 3px solid #ef4444; border-radius: 6px;">
                        <div style="font-size: 13px; font-weight: 600; color: #1e293b;">Tindak Lanjut Laporan</div>
                        <div style="font-size: 12px; color: #42526e; margin-top: 4px;">5 laporan menunggu</div>
                        <div style="font-size: 11px; color: #666d7d; margin-top: 4px;"><i class="fas fa-clock"></i> 4 jam lalu</div>
                    </div>
                    <div style="padding: 12px; background: #dbeafe; border-left: 3px solid #3b82f6; border-radius: 6px;">
                        <div style="font-size: 13px; font-weight: 600; color: #1e293b;">Moderasi Konten</div>
                        <div style="font-size: 12px; color: #42526e; margin-top: 4px;">8 konten menunggu persetujuan</div>
                        <div style="font-size: 11px; color: #666d7d; margin-top: 4px;"><i class="fas fa-clock"></i> 6 jam lalu</div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div style="background: white; border-radius: 14px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: 1px solid #e2e8f0;">
                <div style="font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 20px;">
                    <i class="fas fa-rocket" style="margin-right: 8px; color: #667eea;"></i> Akses Cepat
                </div>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <a href="#" style="padding: 12px 16px; background: linear-gradient(135deg, #fef3c7, #fde68a); color: #f59e0b; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 13px; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px;" onmouseover="this.style.background='#d97706'; this.style.color='white'" onmouseout="this.style.background='linear-gradient(135deg, #fef3c7, #fde68a)'; this.style.color='#f59e0b'">
                        <i class="fas fa-check-double"></i> Persetujuan
                    </a>
                    <a href="#" style="padding: 12px 16px; background: linear-gradient(135deg, #fee2e2, #fecaca); color: #ef4444; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 13px; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px;" onmouseover="this.style.background='#dc2626'; this.style.color='white'" onmouseout="this.style.background='linear-gradient(135deg, #fee2e2, #fecaca)'; this.style.color='#ef4444'">
                        <i class="fas fa-flag"></i> Laporan
                    </a>
                    <a href="#" style="padding: 12px 16px; background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #3b82f6; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 13px; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px;" onmouseover="this.style.background='#0ea5e9'; this.style.color='white'" onmouseout="this.style.background='linear-gradient(135deg, #dbeafe, #bfdbfe)'; this.style.color='#3b82f6'">
                        <i class="fas fa-shield-alt"></i> Moderasi
                    </a>
                    <a href="#" style="padding: 12px 16px; background: linear-gradient(135deg, #dcfce7, #bbf7d0); color: #10b981; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 13px; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px;" onmouseover="this.style.background='#059669'; this.style.color='white'" onmouseout="this.style.background='linear-gradient(135deg, #dcfce7, #bbf7d0)'; this.style.color='#10b981'">
                        <i class="fas fa-chart-bar"></i> Laporan
                    </a>
                </div>
            </div>
        </div>

        <!-- Admin Resources Cards -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
            <!-- Help & Documentation -->
            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 14px; padding: 24px; box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);">
                <div style="font-size: 13px; opacity: 0.9; margin-bottom: 12px; text-transform: uppercase; font-weight: 600;">
                    <i class="fas fa-book-open"></i> Panduan Admin
                </div>
                <div style="display: flex; flex-direction: column; gap: 8px; font-size: 12px;">
                    <div><span style="opacity: 0.8;">Versi Panel:</span> <strong>2.1.0</strong></div>
                    <div><span style="opacity: 0.8;">Mode:</span> <strong>Admin Website</strong></div>
                    <div><span style="opacity: 0.8;">Permissions:</span> <strong>Moderasi & Approval</strong></div>
                    <div style="margin-top: 8px; padding-top: 8px; border-top: 1px solid rgba(255,255,255,0.2);">
                        <a href="#" style="color: white; text-decoration: none; opacity: 0.8; transition: opacity 0.3s ease;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'">Lihat Dokumentasi →</a>
                    </div>
                </div>
            </div>

            <!-- Your Profile -->
            <div style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); color: white; border-radius: 14px; padding: 24px; box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);">
                <div style="font-size: 13px; opacity: 0.9; margin-bottom: 12px; text-transform: uppercase; font-weight: 600;">
                    <i class="fas fa-user-circle"></i> Profil Anda
                </div>
                <div style="display: flex; flex-direction: column; gap: 8px; font-size: 12px;">
                    <div><span style="opacity: 0.8;">Admin:</span> <strong>John Doe</strong></div>
                    <div><span style="opacity: 0.8;">Email:</span> <strong>john@example.com</strong></div>
                    <div><span style="opacity: 0.8;">Last Login:</span> <strong>Hari ini, 09:15</strong></div>
                    <div style="margin-top: 8px; padding-top: 8px; border-top: 1px solid rgba(255,255,255,0.2);">
                        <a href="#" style="color: white; text-decoration: none; opacity: 0.8; transition: opacity 0.3s ease;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'">Edit Profil →</a>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border-radius: 14px; padding: 24px; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);">
                <div style="font-size: 13px; opacity: 0.9; margin-bottom: 12px; text-transform: uppercase; font-weight: 600;">
                    <i class="fas fa-chart-line"></i> Ringkasan Bulan Ini
                </div>
                <div style="display: flex; flex-direction: column; gap: 8px; font-size: 12px;">
                    <div><span style="opacity: 0.8;">Persetujuan Dibuat:</span> <strong>147</strong></div>
                    <div><span style="opacity: 0.8;">Laporan Ditangani:</span> <strong>23</strong></div>
                    <div><span style="opacity: 0.8;">Konten Dimoderasi:</span> <strong>89</strong></div>
                    <div style="margin-top: 8px; padding-top: 8px; border-top: 1px solid rgba(255,255,255,0.2);">
                        <a href="#" style="color: white; text-decoration: none; opacity: 0.8; transition: opacity 0.3s ease;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'">Lihat Laporan Detail →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Dark Mode Styles -->
<style>
html.dark-mode {
    --bg-card: #1e293b;
    --text-primary: #f1f5f9;
    --text-secondary: #cbd5e1;
    --border-color: #334155;
}

html.dark-mode div[style*="background: white"] {
    background: #1e293b !important;
    border-color: #334155 !important;
}

html.dark-mode div[style*="color: #1e293b"] {
    color: #f1f5f9 !important;
}

html.dark-mode div[style*="color: #64748b"] {
    color: #cbd5e1 !important;
}

html.dark-mode div[style*="color: #94a3b8"] {
    color: #94a3b8 !important;
}

html.dark-mode div[style*="background: #f8fafc"] {
    background: #334155 !important;
}

html.dark-mode div[style*="background: linear-gradient"] {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%) !important;
}

html.dark-mode h1 {
    color: #f1f5f9 !important;
}

html.dark-mode p {
    color: #cbd5e1 !important;
}

html.dark-mode span[style*="color"] {
    color: inherit !important;
}
</style>

<script>
// Update current time
function updateTime() {
    const now = new Date();
    const options = { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    };
    document.getElementById('current-time').textContent = now.toLocaleDateString('id-ID', options);
}

updateTime();
setInterval(updateTime, 60000);
</script>
@endsection
